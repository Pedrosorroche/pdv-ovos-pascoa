@extends('layouts.app')
@section('title', 'Pedidos')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0" style="font-weight:800;">Pedidos</h2>
        <p class="text-muted mb-0 small">Gerencie todos os pedidos de ovos de páscoa</p>
    </div>
    <a href="{{ route('pedidos.create') }}" class="btn btn-primary rounded-pill px-4">
        <i class="bi bi-plus-circle me-1"></i> Novo Pedido
    </a>
</div>

<!-- Filtros -->
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small mb-1 fw-bold">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Todos</option>
                    @foreach(['pendente' => 'Pendente', 'confirmado' => 'Confirmado', 'entregue' => 'Entregue', 'cancelado' => 'Cancelado'] as $val => $label)
                        <option value="{{ $val }}" {{ request('status') == $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small mb-1 fw-bold">Buscar cliente</label>
                <input type="text" name="busca" class="form-control form-control-sm" placeholder="Nome do cliente..." value="{{ request('busca') }}">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-sm btn-primary w-100 rounded-pill">Filtrar</button>
            </div>
            <div class="col-md-2">
                <a href="{{ route('pedidos.index') }}" class="btn btn-sm btn-outline-secondary w-100 rounded-pill">Limpar</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr style="background: #faf5ff;">
                        <th>#</th>
                        <th>Cliente</th>
                        <th>Itens</th>
                        <th>Total</th>
                        <th>Pago</th>
                        <th>Saldo</th>
                        <th>Status</th>
                        <th>Entrega</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pedidos as $pedido)
                    <tr>
                        <td class="text-muted small">#{{ $pedido->id }}</td>
                        <td>
                            <strong>{{ $pedido->cliente_nome ?? $pedido->cliente->nome }}</strong>
                            @if($pedido->cliente_telefone)
                                <br><small class="text-muted">{{ $pedido->cliente_telefone }}</small>
                            @endif
                        </td>
                        <td>
                            @foreach($pedido->itens as $item)
                                <div class="small">
                                    @if($item->tamanho)
                                        <span class="badge bg-light text-dark" style="font-size:.65rem">{{ $item->tamanho }}</span>
                                        <span class="badge bg-light text-dark" style="font-size:.65rem">{{ ['ao_leite'=>'Ao Leite','meio_amargo'=>'Meio Amargo','branco'=>'Branco'][$item->tipo_chocolate] ?? '' }}</span>
                                        @if($item->tipo_casca === 'trufada')<span class="badge bg-warning text-dark" style="font-size:.65rem">Trufada</span>@endif
                                        <span class="badge" style="font-size:.65rem; background:var(--primary); color:#fff">{{ $item->sabor_recheio }}</span>
                                        <span class="text-muted">x{{ $item->quantidade }}</span>
                                    @else
                                        {{ $item->descricao }} x{{ $item->quantidade }}
                                    @endif
                                </div>
                            @endforeach
                        </td>
                        <td class="fw-bold">
                            R$ {{ number_format($pedido->valor_final, 2, ',', '.') }}
                            @if($pedido->desconto > 0)
                                <br><small class="text-danger fw-normal">desc. R$ {{ number_format($pedido->desconto, 2, ',', '.') }}</small>
                            @endif
                        </td>
                        <td class="text-success">R$ {{ number_format($pedido->total_pago, 2, ',', '.') }}</td>
                        <td class="{{ $pedido->saldo > 0 ? 'text-danger fw-bold' : 'text-success' }}">
                            R$ {{ number_format($pedido->saldo, 2, ',', '.') }}
                        </td>
                        <td><span class="badge badge-status-{{ $pedido->status }} rounded-pill">{{ ucfirst($pedido->status) }}</span></td>
                        <td>
                            @if($pedido->tem_entrega)
                                <span class="badge bg-info rounded-pill text-dark">
                                    @if($pedido->entrega)
                                        {{ \App\Models\Entrega::statusLabels()[$pedido->entrega->status] ?? '—' }}
                                    @else
                                        <i class="bi bi-truck"></i> Sim
                                    @endif
                                </span>
                            @else
                                <span class="badge bg-light text-dark rounded-pill">Retirada</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('pedidos.show', $pedido) }}" class="btn btn-sm btn-outline-primary rounded-circle" style="width:30px; height:30px; padding:0; display:inline-flex; align-items:center; justify-content:center;">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('pedidos.edit', $pedido) }}" class="btn btn-sm btn-outline-warning rounded-circle" style="width:30px; height:30px; padding:0; display:inline-flex; align-items:center; justify-content:center;">
                                    <i class="bi bi-pencil"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-5">
                            <i class="bi bi-basket" style="font-size:2rem; opacity:.3"></i>
                            <p class="mt-2 mb-0">Nenhum pedido encontrado.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($pedidos->hasPages())
    <div class="card-footer bg-white">{{ $pedidos->links() }}</div>
    @endif
</div>
@endsection
