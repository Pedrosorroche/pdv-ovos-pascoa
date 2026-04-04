<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Cliente;
use App\Models\ItemPedido;
use App\Models\Pagamento;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPedidos = Pedido::count();
        $pedidosPendentes = Pedido::where('status', 'pendente')->count();
        $pedidosEntregues = Pedido::where('status', 'entregue')->count();
        $totalClientes = Cliente::count();
        $totalReceitas = Pagamento::sum('valor');
        $totalVendas = Pedido::where('status', '!=', 'cancelado')->sum('valor_total');
        $saldoAberto = $totalVendas - $totalReceitas;
        $totalOvosVendidos = ItemPedido::whereHas('pedido', fn($q) => $q->where('status', '!=', 'cancelado'))->sum('quantidade');

        $pedidosRecentes = Pedido::with(['cliente', 'pagamentos'])
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        $pedidosPorStatus = Pedido::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return Inertia::render('Dashboard', [
            'totalPedidos'       => $totalPedidos,
            'pedidosPendentes'   => $pedidosPendentes,
            'pedidosEntregues'   => $pedidosEntregues,
            'totalClientes'      => $totalClientes,
            'totalReceitas'      => (float) $totalReceitas,
            'totalVendas'        => (float) $totalVendas,
            'saldoAberto'        => (float) $saldoAberto,
            'totalOvosVendidos'  => (int) $totalOvosVendidos,
            'pedidosRecentes'    => $pedidosRecentes,
            'pedidosPorStatus'   => $pedidosPorStatus,
        ]);
    }
}

