@extends('layouts.app')
@section('title', 'Pagamentos')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-cash-coin me-2"></i>Pagamentos</h2>
    <a href="{{ route('pagamentos.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Registrar Pagamento</a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Data</th>
                        <th>Pedido</th>
                        <th>Cliente</th>
                        <th>Tipo</th>
                        <th>Forma</th>
                        <th class="text-end">Valor</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pagamentos as $pgto)
                    <tr>
                        <td class="text-muted small">{{ $pgto->id }}</td>
                        <td>{{ $pgto->data_pagamento->format('d/m/Y') }}</td>
                        <td><a href="{{ route('pedidos.show', $pgto->pedido_id) }}" class="text-decoration-none">#{{ $pgto->pedido_id }}</a></td>
                        <td>{{ $pgto->pedido->cliente->nome }}</td>
                        <td>
                            @if($pgto->tipo === 'entrada')
                                <span class="badge bg-warning text-dark">Entrada</span>
                            @elseif($pgto->tipo === 'total')
                                <span class="badge bg-success">Total</span>
                            @else
                                <span class="badge bg-info text-dark">Complemento</span>
                            @endif
                        </td>
                        <td>{{ \App\Models\Pagamento::formasLabels()[$pgto->forma_pagamento] ?? $pgto->forma_pagamento }}</td>
                        <td class="text-end fw-bold text-success">R$ {{ number_format($pgto->valor, 2, ',', '.') }}</td>
                        <td>
                            <a href="{{ route('pedidos.show', $pgto->pedido_id) }}" class="btn btn-sm btn-outline-info me-1"><i class="bi bi-eye"></i></a>
                            <form action="{{ route('pagamentos.destroy', $pgto) }}" method="POST" class="d-inline" onsubmit="return confirm('Remover pagamento?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">Nenhum pagamento registrado.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($pagamentos->hasPages())
    <div class="card-footer">{{ $pagamentos->links() }}</div>
    @endif
</div>
@endsection
