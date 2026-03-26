<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Cliente;
use App\Models\Pagamento;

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

        $pedidosRecentes = Pedido::with(['cliente', 'pagamentos'])
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        $pedidosPorStatus = Pedido::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('dashboard', compact(
            'totalPedidos',
            'pedidosPendentes',
            'pedidosEntregues',
            'totalClientes',
            'totalReceitas',
            'totalVendas',
            'saldoAberto',
            'pedidosRecentes',
            'pedidosPorStatus'
        ));
    }
}
