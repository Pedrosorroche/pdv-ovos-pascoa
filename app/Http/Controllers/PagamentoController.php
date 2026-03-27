<?php

namespace App\Http\Controllers;

use App\Models\Pagamento;
use App\Models\Pedido;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PagamentoController extends Controller
{
    public function index()
    {
        $pagamentos = Pagamento::with('pedido.cliente')->orderByDesc('data_pagamento')->paginate(15);
        return Inertia::render('Pagamentos/Index', ['pagamentos' => $pagamentos]);
    }

    public function create()
    {
        $pedidos = Pedido::with('cliente')
            ->whereIn('status', ['pendente', 'confirmado'])
            ->orderByDesc('created_at')
            ->get();
        return Inertia::render('Pagamentos/Create', [
            'pedidos'      => $pedidos,
            'tiposLabels'  => Pagamento::tiposLabels(),
            'formasLabels' => Pagamento::formasLabels(),
            'pedidoId'     => request('pedido_id'),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pedido_id'       => 'required|exists:pedidos,id',
            'valor'           => 'required|numeric|min:0.01',
            'tipo'            => 'required|in:entrada,total,complemento',
            'forma_pagamento' => 'required|in:dinheiro,pix,cartao_credito,cartao_debito,transferencia',
            'data_pagamento'  => 'required|date',
            'observacoes'     => 'nullable|string',
        ]);

        $pedido = Pedido::findOrFail($validated['pedido_id']);
        $totalPago = $pedido->pagamentos->sum('valor') + $validated['valor'];

        Pagamento::create($validated);

        if ($totalPago >= $pedido->valor_final && $pedido->status === 'pendente') {
            $pedido->update(['status' => 'confirmado']);
        }

        return redirect()->route('pedidos.show', $pedido)->with('success', 'Pagamento registrado com sucesso!');
    }

    public function show(Pagamento $pagamento)
    {
        $pagamento->load('pedido.cliente');
        return view('pagamentos.show', compact('pagamento'));
    }

    public function edit(Pagamento $pagamento)
    {
        $pagamento->load('pedido.cliente');
        return Inertia::render('Pagamentos/Edit', [
            'pagamento'    => $pagamento,
            'tiposLabels'  => Pagamento::tiposLabels(),
            'formasLabels' => Pagamento::formasLabels(),
        ]);
    }

    public function update(Request $request, Pagamento $pagamento)
    {
        $validated = $request->validate([
            'valor'           => 'required|numeric|min:0.01',
            'tipo'            => 'required|in:entrada,total,complemento',
            'forma_pagamento' => 'required|in:dinheiro,pix,cartao_credito,cartao_debito,transferencia',
            'data_pagamento'  => 'required|date',
            'observacoes'     => 'nullable|string',
        ]);

        $pagamento->update($validated);

        return redirect()->route('pedidos.show', $pagamento->pedido_id)->with('success', 'Pagamento atualizado!');
    }

    public function destroy(Pagamento $pagamento)
    {
        $pedidoId = $pagamento->pedido_id;
        $pagamento->delete();

        return redirect()->route('pedidos.show', $pedidoId)->with('success', 'Pagamento removido com sucesso!');
    }
}
