<?php

namespace App\Http\Controllers;

use App\Models\ItemPedido;
use App\Models\Pedido;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProducaoController extends Controller
{
    public function index(Request $request)
    {
        // Pedidos ativos para produção (excluindo cancelados e já entregues)
        $query = Pedido::with(['itens', 'entrega'])
            ->whereNotIn('status', ['cancelado', 'entregue'])
            ->orderByDesc('created_at');

        if ($request->filled('busca')) {
            $query->where('cliente_nome', 'like', '%' . $request->busca . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('tamanho')) {
            $query->whereHas('itens', fn($q) => $q->where('tamanho', $request->tamanho));
        }

        if ($request->filled('sabor_recheio')) {
            $query->whereHas('itens', fn($q) => $q->where('sabor_recheio', 'like', '%' . $request->sabor_recheio . '%'));
        }

        if ($request->filled('apenas_pendentes')) {
            $query->whereHas('itens', fn($q) => $q->where('produzido', false));
        }

        $pedidos = $query->get();

        // Totais para o cabeçalho
        $totalItens    = ItemPedido::whereHas('pedido', fn($q) => $q->whereNotIn('status', ['cancelado', 'entregue']))->count();
        $totalProduzidos = ItemPedido::whereHas('pedido', fn($q) => $q->whereNotIn('status', ['cancelado', 'entregue']))->where('produzido', true)->count();

        return Inertia::render('Producao/Index', [
            'pedidos'         => $pedidos,
            'totalItens'      => $totalItens,
            'totalProduzidos' => $totalProduzidos,
            'filters'         => $request->only(['busca', 'status', 'tamanho', 'sabor_recheio', 'apenas_pendentes']),
        ]);
    }

    public function toggleItem(Request $request, ItemPedido $item)
    {
        $produzido = $request->boolean('produzido');

        $item->update([
            'produzido'   => $produzido,
            'produzido_em' => $produzido ? now() : null,
        ]);

        // Verifica se todos os itens do pedido foram produzidos
        $pedido = $item->pedido;
        $totalItens     = $pedido->itens()->count();
        $totalProduzidos = $pedido->itens()->where('produzido', true)->count();

        if ($totalProduzidos === $totalItens && $totalItens > 0) {
            // Só avança se o pedido ainda não estava em status mais avançado
            if (in_array($pedido->status, ['pendente', 'confirmado'])) {
                $pedido->update(['status' => 'aguardando_entrega']);
            }
        } else {
            // Se desmarcou um item e o pedido estava aguardando entrega, volta para confirmado
            if ($pedido->status === 'aguardando_entrega') {
                $pedido->update(['status' => 'confirmado']);
            }
        }

        return response()->json([
            'produzido'      => $item->produzido,
            'pedido_status'  => $pedido->fresh()->status,
            'total_pedido'   => $totalItens,
            'produzidos_pedido' => $totalProduzidos,
        ]);
    }
}
