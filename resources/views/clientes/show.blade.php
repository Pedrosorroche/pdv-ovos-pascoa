@extends('layouts.app')
@section('title', $cliente->nome)
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-person me-2"></i>{{ $cliente->nome }}</h2>
    <div class="d-flex gap-2">
        <a href="{{ route('clientes.edit', $cliente) }}" class="btn btn-warning"><i class="bi bi-pencil me-1"></i> Editar</a>
        <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Voltar</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body">
                <h6 class="text-muted mb-3">Contato</h6>
                <p class="mb-1"><i class="bi bi-phone me-2 text-success"></i>{{ $cliente->telefone ?? '—' }}</p>
                <p class="mb-1"><i class="bi bi-envelope me-2 text-primary"></i>{{ $cliente->email ?? '—' }}</p>
                @if($cliente->observacoes)
                <hr>
                <p class="mb-0 small text-muted">{{ $cliente->observacoes }}</p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Pedidos</h6>
                <a href="{{ route('pedidos.create') }}?cliente_id={{ $cliente->id }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-lg"></i> Novo Pedido
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Data</th>
                                <th>Total</th>
                                <th>Pago</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($cliente->pedidos as $pedido)
                            <tr>
                                <td>#{{ $pedido->id }}</td>
                                <td>{{ $pedido->created_at->format('d/m/Y') }}</td>
                                <td>R$ {{ number_format($pedido->valor_total, 2, ',', '.') }}</td>
                                <td class="text-success">R$ {{ number_format($pedido->total_pago, 2, ',', '.') }}</td>
                                <td><span class="badge badge-status-{{ $pedido->status }}">{{ ucfirst($pedido->status) }}</span></td>
                                <td><a href="{{ route('pedidos.show', $pedido) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a></td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="text-center text-muted py-3">Sem pedidos.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
