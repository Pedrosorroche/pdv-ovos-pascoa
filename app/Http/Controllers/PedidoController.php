<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Cliente;
use App\Models\ItemPedido;
use App\Models\OpcaoOvo;
use App\Models\Pagamento;
use App\Models\Entrega;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class PedidoController extends Controller
{
    /**
     * Calcula o preço unitário consultando as opções salvas no banco.
     */
    public static function calcPrecoUnitario(string $tamanho, string $tipoCasca, string $saborRecheio): float
    {
        $opcoes = OpcaoOvo::where('ativo', true)->get();

        $base     = (float) ($opcoes->where('tipo', 'tamanho')->where('codigo', $tamanho)->first()?->preco_base ?? 0);
        $addCasca = (float) ($opcoes->where('tipo', 'casca')->where('codigo', $tipoCasca)->first()?->preco_adicional ?? 0);
        $addSabor = (float) ($opcoes->where('tipo', 'sabor')->where('label', $saborRecheio)->first()?->preco_adicional ?? 0);

        return $base + $addCasca + $addSabor;
    }

    public function index(Request $request)
    {
        $query = Pedido::with(['cliente', 'itens', 'pagamentos', 'entrega'])->orderByDesc('created_at');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('busca')) {
            $busca = $request->busca;
            $query->where(function ($q) use ($busca) {
                $q->where('cliente_nome', 'like', "%{$busca}%")
                  ->orWhereHas('cliente', fn($c) => $c->where('nome', 'like', "%{$busca}%"));
            });
        }

        // Filtros por características dos itens do pedido
        if ($request->filled('tamanho')) {
            $query->whereHas('itens', fn($q) => $q->where('tamanho', $request->tamanho));
        }

        if ($request->filled('tipo_chocolate')) {
            $query->whereHas('itens', fn($q) => $q->where('tipo_chocolate', $request->tipo_chocolate));
        }

        if ($request->filled('tipo_casca')) {
            $query->whereHas('itens', fn($q) => $q->where('tipo_casca', $request->tipo_casca));
        }

        if ($request->filled('sabor_recheio')) {
            $query->whereHas('itens', fn($q) => $q->where('sabor_recheio', 'like', '%' . $request->sabor_recheio . '%'));
        }

        if ($request->filled('tem_entrega')) {
            $query->where('tem_entrega', $request->boolean('tem_entrega'));
        }

        $pedidos = $query->paginate(15)->withQueryString();

        // Opções para os filtros do Index
        $opcoes = OpcaoOvo::where('ativo', true)->orderBy('ordem')->get();
        $opcoesParaFiltro = [
            'tamanhos'   => $opcoes->where('tipo', 'tamanho')->values(),
            'chocolates' => $opcoes->where('tipo', 'chocolate')->values(),
            'cascas'     => $opcoes->where('tipo', 'casca')->values(),
            'sabores'    => $opcoes->where('tipo', 'sabor')->pluck('label')->values(),
        ];

        return Inertia::render('Pedidos/Index', [
            'pedidos'        => $pedidos,
            'filters'        => $request->only(['status', 'busca', 'tamanho', 'tipo_chocolate', 'tipo_casca', 'sabor_recheio', 'tem_entrega']),
            'opcoesParaFiltro' => $opcoesParaFiltro,
        ]);
    }

    public function create()
    {
        $cfg = OpcaoOvo::paraConfigurador();

        return Inertia::render('Pedidos/Create', [
            'tamanhos'   => $cfg['tamanhos'],
            'chocolates' => $cfg['chocolates'],
            'cascas'     => $cfg['cascas'],
            'sabores'    => $cfg['sabores'],
        ]);
    }

    public function store(Request $request)
    {
        $opcoes = OpcaoOvo::where('ativo', true)->get();
        $tamanhosCodigos  = $opcoes->where('tipo', 'tamanho')->pluck('codigo')->toArray();
        $chocolateCodigos = $opcoes->where('tipo', 'chocolate')->pluck('codigo')->toArray();
        $cascaCodigos     = $opcoes->where('tipo', 'casca')->pluck('codigo')->toArray();

        $request->validate([
            'cliente_nome'           => 'required|string|max:255',
            'cliente_telefone'       => 'nullable|string|max:20',
            'itens'                  => 'required|array|min:1',
            'itens.*.tamanho'        => array_filter(['nullable', 'string', 'max:50', $tamanhosCodigos ? 'in:' . implode(',', $tamanhosCodigos) : null]),
            'itens.*.tipo_chocolate' => ['required', 'in:' . implode(',', $chocolateCodigos)],
            'itens.*.tipo_casca'     => ['required', 'in:' . implode(',', $cascaCodigos)],
            'itens.*.sabor_recheio'  => 'required|string|max:100',
            'itens.*.quantidade'     => 'required|integer|min:1',
            'desconto'               => 'nullable|numeric|min:0',
            'valor_entrada'          => 'nullable|numeric|min:0',
            'forma_pagamento_entrada'=> 'nullable|required_with:valor_entrada|in:dinheiro,pix,cartao_credito,cartao_debito,transferencia',
            'tem_entrega'            => 'nullable|boolean',
            'observacoes'            => 'nullable|string',
            'logradouro'             => 'required_if:tem_entrega,1|nullable|string|max:255',
            'numero'                 => 'nullable|string|max:20',
            'complemento'            => 'nullable|string|max:100',
            'bairro'                 => 'nullable|string|max:100',
            'cidade'                 => 'required_if:tem_entrega,1|nullable|string|max:100',
            'estado'                 => 'nullable|string|size:2',
            'cep'                    => 'nullable|string|max:9',
            'obs_entrega'            => 'nullable|string',
        ]);

        DB::transaction(function () use ($request) {
            $cliente = null;
            if ($request->cliente_telefone) {
                $cliente = Cliente::where('telefone', $request->cliente_telefone)->first();
            }
            if (!$cliente) {
                $cliente = Cliente::create([
                    'nome'     => $request->cliente_nome,
                    'telefone' => $request->cliente_telefone,
                ]);
            } else {
                $cliente->update(['nome' => $request->cliente_nome]);
            }

            $temEntrega = $request->boolean('tem_entrega');
            $desconto = floatval($request->desconto ?? 0);

            $pedido = Pedido::create([
                'cliente_id'       => $cliente->id,
                'cliente_nome'     => $request->cliente_nome,
                'cliente_telefone' => $request->cliente_telefone,
                'tem_entrega'      => $temEntrega,
                'status'           => 'pendente',
                'observacoes'      => $request->observacoes,
                'valor_total'      => 0,
                'desconto'         => $desconto,
            ]);

            $total = 0;
            foreach ($request->itens as $item) {
                $precoUnitario = self::calcPrecoUnitario(
                    $item['tamanho'],
                    $item['tipo_casca'],
                    $item['sabor_recheio']
                );
                $subtotal = $precoUnitario * $item['quantidade'];

                ItemPedido::create([
                    'pedido_id'      => $pedido->id,
                    'tamanho'        => $item['tamanho'],
                    'tipo_chocolate' => $item['tipo_chocolate'],
                    'tipo_casca'     => $item['tipo_casca'],
                    'sabor_recheio'  => $item['sabor_recheio'],
                    'quantidade'     => $item['quantidade'],
                    'preco_unitario' => $precoUnitario,
                    'subtotal'       => $subtotal,
                ]);
                $total += $subtotal;
            }

            $pedido->update(['valor_total' => $total]);

            // Registrar pagamento de entrada se informado
            $valorEntrada = floatval($request->valor_entrada ?? 0);
            if ($valorEntrada > 0) {
                Pagamento::create([
                    'pedido_id'       => $pedido->id,
                    'valor'           => $valorEntrada,
                    'tipo'            => 'entrada',
                    'forma_pagamento' => $request->forma_pagamento_entrada,
                    'data_pagamento'  => now()->toDateString(),
                    'observacoes'     => 'Entrada registrada na criação do pedido',
                ]);

                $valorFinal = $total - $desconto;
                if ($valorEntrada >= $valorFinal) {
                    $pedido->update(['status' => 'confirmado']);
                }
            }

            if ($temEntrega) {
                Entrega::create([
                    'pedido_id'   => $pedido->id,
                    'logradouro'  => $request->logradouro,
                    'numero'      => $request->numero,
                    'complemento' => $request->complemento,
                    'bairro'      => $request->bairro,
                    'cidade'      => $request->cidade,
                    'estado'      => $request->estado ?? 'SP',
                    'cep'         => $request->cep,
                    'status'      => 'pendente',
                    'observacoes' => $request->obs_entrega,
                ]);
            }
        });

        return redirect()->route('pedidos.index')->with('success', 'Pedido criado com sucesso!');
    }

    public function show(Pedido $pedido)
    {
        $pedido->load(['cliente', 'itens', 'pagamentos', 'entrega']);
        return Inertia::render('Pedidos/Show', ['pedido' => $pedido]);
    }

    public function pdf(Pedido $pedido)
    {
        $pedido->load(['cliente', 'itens', 'pagamentos', 'entrega']);

        $pagamentos = $pedido->pagamentos->sortBy('data_pagamento');
        $valorFinal = (float) $pedido->valor_final;
        $totalPago = (float) $pedido->total_pago;
        $saldo = max(0, $valorFinal - $totalPago);

        $pdf = Pdf::loadView('pedidos.pdf', [
            'pedido' => $pedido,
            'pagamentos' => $pagamentos,
            'valorFinal' => $valorFinal,
            'totalPago' => $totalPago,
            'saldo' => $saldo,
        ])->setPaper('a4');

        return $pdf->download("pedido-{$pedido->id}.pdf");
    }

    public function pdfWhatsapp(Pedido $pedido)
    {
        $pedido->load(['itens', 'pagamentos', 'entrega']);

        $valorFinal = (float) $pedido->valor_final;
        $totalPago  = (float) $pedido->total_pago;
        $saldo      = max(0, $valorFinal - $totalPago);

        $pdf = Pdf::loadView('pedidos.pdf-whatsapp', [
            'pedido'     => $pedido,
            'valorFinal' => $valorFinal,
            'totalPago'  => $totalPago,
            'saldo'      => $saldo,
        ])->setPaper('a4');

        return $pdf->download("pedido-{$pedido->id}-resumo.pdf");
    }

    public function edit(Pedido $pedido)
    {
        $pedido->load(['itens', 'entrega']);
        $cfg = OpcaoOvo::paraConfigurador();
        return Inertia::render('Pedidos/Edit', [
            'pedido'     => $pedido,
            'tamanhos'   => $cfg['tamanhos'],
            'chocolates' => $cfg['chocolates'],
            'cascas'     => $cfg['cascas'],
            'sabores'    => $cfg['sabores'],
        ]);
    }

    public function update(Request $request, Pedido $pedido)
    {
        $request->validate([
            'status'      => 'required|in:pendente,confirmado,aguardando_entrega,entregue,cancelado',
            'observacoes' => 'nullable|string',
        ]);

        $pedido->update([
            'status'      => $request->status,
            'observacoes' => $request->observacoes,
        ]);

        return redirect()->route('pedidos.show', $pedido)->with('success', 'Pedido atualizado com sucesso!');
    }

    public function destroy(Pedido $pedido)
    {
        if ($pedido->pagamentos()->exists()) {
            return back()->with('error', 'Pedido possui pagamentos registrados e não pode ser excluído.');
        }

        DB::transaction(function () use ($pedido) {
            $pedido->entrega?->delete();
            $pedido->itens()->delete();
            $pedido->delete();
        });

        return redirect()->route('pedidos.index')->with('success', 'Pedido excluído com sucesso!');
    }
}
