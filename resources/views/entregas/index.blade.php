@extends('layouts.app')
@section('title', 'Entregas')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-truck me-2"></i>Entregas</h2>
</div>

<!-- Filtro -->
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small mb-1">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Todos</option>
                    @foreach(\App\Models\Entrega::statusLabels() as $val => $label)
                        <option value="{{ $val }}" {{ request('status') == $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-sm btn-primary w-100">Filtrar</button>
            </div>
            <div class="col-md-2">
                <a href="{{ route('entregas.index') }}" class="btn btn-sm btn-outline-secondary w-100">Limpar</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Pedido</th>
                        <th>Cliente</th>
                        <th>Endereço</th>
                        <th>Status</th>
                        <th>Data Entrega</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($entregas as $e)
                    <tr>
                        <td><a href="{{ route('pedidos.show', $e->pedido_id) }}" class="text-decoration-none">#{{ $e->pedido_id }}</a></td>
                        <td><strong>{{ $e->pedido->cliente->nome }}</strong></td>
                        <td class="small">
                            {{ $e->logradouro }}{{ $e->numero ? ', '.$e->numero : '' }}
                            @if($e->bairro) — {{ $e->bairro }} @endif
                            <br>{{ $e->cidade }} - {{ $e->estado }}
                        </td>
                        <td>
                            @if($e->status === 'entregue')
                                <span class="badge bg-success">Entregue</span>
                            @elseif($e->status === 'saiu_para_entrega')
                                <span class="badge bg-info text-dark">Saiu p/ Entrega</span>
                            @else
                                <span class="badge bg-warning text-dark">Pendente</span>
                            @endif
                        </td>
                        <td class="small">{{ $e->data_entrega ? $e->data_entrega->format('d/m/Y') : '—' }}</td>
                        <td>
                            <a href="{{ route('entregas.show', $e) }}" class="btn btn-sm btn-outline-info me-1"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('entregas.edit', $e) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Nenhuma entrega cadastrada.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($entregas->hasPages())
    <div class="card-footer">{{ $entregas->links() }}</div>
    @endif
</div>
@endsection
