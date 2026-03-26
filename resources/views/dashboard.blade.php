@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')

<h2 class="mb-1" style="font-weight:800;">Dashboard</h2>
<p class="text-muted mb-4">Visão geral do seu negócio de ovos de páscoa</p>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#7c3aed,#6d28d9);">
            <i class="bi bi-bag-fill stat-icon"></i>
            <div class="stat-value">{{ $totalPedidos }}</div>
            <div class="stat-label">Total de Pedidos</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#f59e0b,#d97706);">
            <i class="bi bi-clock-fill stat-icon"></i>
            <div class="stat-value">{{ $pedidosPendentes }}</div>
            <div class="stat-label">Pedidos Pendentes</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#10b981,#059669);">
            <i class="bi bi-check-circle-fill stat-icon"></i>
            <div class="stat-value">{{ $pedidosEntregues }}</div>
            <div class="stat-label">Entregues</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#3b82f6,#2563eb);">
            <i class="bi bi-people-fill stat-icon"></i>
            <div class="stat-value">{{ $totalClientes }}</div>
            <div class="stat-label">Clientes</div>
        </div>
    </div>
</div>

<!-- Financial Summary -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <div class="text-muted small fw-bold mb-1">TOTAL EM VENDAS</div>
                <div class="fs-4 fw-bold text-primary">R$ {{ number_format($totalVendas, 2, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <div class="text-muted small fw-bold mb-1">TOTAL RECEBIDO</div>
                <div class="fs-4 fw-bold text-success">R$ {{ number_format($totalReceitas, 2, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <div class="text-muted small fw-bold mb-1">SALDO EM ABERTO</div>
                <div class="fs-4 fw-bold text-danger">R$ {{ number_format($saldoAberto, 2, ',', '.') }}</div>
            </div>
        </div>
    </div>
</div>

<!-- Pedidos por Status -->
<div class="row g-3 mb-4">
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header bg-white fw-bold"><i class="bi bi-pie-chart me-1"></i> Por Status</div>
            <div class="card-body">
                @foreach($pedidosPorStatus as $status => $total)
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge badge-status-{{ $status }} px-3 py-1">{{ ucfirst($status) }}</span>
                        <strong>{{ $total }}</strong>
                    </div>
                @endforeach
                @if($pedidosPorStatus->isEmpty())
                    <p class="text-muted small mb-0">Nenhum pedido ainda.</p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header bg-white fw-bold"><i class="bi bi-clock-history me-1"></i> Pedidos Recentes</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Cliente</th>
                                <th>Valor</th>
                                <th>Status</th>
                                <th>Data</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pedidosRecentes as $pedido)
                            <tr>
                                <td class="text-muted small">{{ $pedido->id }}</td>
                                <td><strong>{{ $pedido->cliente_nome ?: ($pedido->cliente->nome ?? '—') }}</strong></td>
                                <td>R$ {{ number_format($pedido->valor_total, 2, ',', '.') }}</td>
                                <td><span class="badge badge-status-{{ $pedido->status }}">{{ ucfirst($pedido->status) }}</span></td>
                                <td class="text-muted small">{{ $pedido->created_at->format('d/m/Y') }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center text-muted py-3">Nenhum pedido encontrado.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
