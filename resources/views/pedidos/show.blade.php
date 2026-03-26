@extends('layouts.app')
@section('title', 'Pedido #' . $pedido->id)
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0" style="font-weight:800;">Pedido #{{ $pedido->id }}</h2>
        <p class="text-muted mb-0 small">Criado em {{ $pedido->created_at->format('d/m/Y H:i') }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('pedidos.edit', $pedido) }}" class="btn btn-warning rounded-pill px-3"><i class="bi bi-pencil me-1"></i> Editar Status</a>
        <a href="{{ route('pedidos.index') }}" class="btn btn-outline-secondary rounded-pill px-3"><i class="bi bi-arrow-left me-1"></i> Voltar</a>
    </div>
</div>

<div class="row g-4">
    <!-- Info Principal -->
    <div class="col-lg-8">
        <!-- Itens -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0 fw-bold"><i class="bi bi-egg me-2" style="color:var(--primary)"></i>Itens do Pedido</h6>
            </div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead>
                        <tr style="background:#faf5ff;">
                            <th>Produto</th>
                            <th class="text-center">Qtd</th>
                            <th class="text-end">Preço Unit.</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pedido->itens as $item)
                        <tr>
                            <td>
                                @if($item->tamanho)
                                    <strong>Ovo {{ $item->tamanho === 'P' ? 'Pequeno' : 'Médio' }} ({{ $item->tamanho }})</strong>
                                    <div class="mt-1">
                                        <span class="badge bg-secondary" style="font-size:.7rem">{{ ['ao_leite'=>'Ao Leite','meio_amargo'=>'Meio Amargo','branco'=>'Branco'][$item->tipo_chocolate] ?? $item->tipo_chocolate }}</span>
                                        <span class="badge {{ $item->tipo_casca === 'trufada' ? 'bg-warning text-dark' : 'bg-light text-dark' }}" style="font-size:.7rem">Casca {{ ucfirst($item->tipo_casca) }}</span>
                                        <span class="badge rounded-pill" style="font-size:.7rem; background:var(--primary); color:#fff">{{ $item->sabor_recheio }}</span>
                                    </div>
                                @else
                                    <strong>{{ $item->descricao }}</strong>
                                @endif
                            </td>
                            <td class="text-center">{{ $item->quantidade }}</td>
                            <td class="text-end">R$ {{ number_format($item->preco_unitario, 2, ',', '.') }}</td>
                            <td class="text-end fw-bold">R$ {{ number_format($item->subtotal, 2, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr style="background:#faf5ff;">
                            <td colspan="3" class="text-end">Subtotal:</td>
                            <td class="text-end fw-bold">R$ {{ number_format($pedido->valor_total, 2, ',', '.') }}</td>
                        </tr>
                        @if($pedido->desconto > 0)
                        <tr style="background:#fef3c7;">
                            <td colspan="3" class="text-end text-danger">Desconto:</td>
                            <td class="text-end fw-bold text-danger">- R$ {{ number_format($pedido->desconto, 2, ',', '.') }}</td>
                        </tr>
                        @endif
                        <tr style="background:#faf5ff;">
                            <td colspan="3" class="text-end fw-bold">Total a Pagar:</td>
                            <td class="text-end fw-bold fs-5" style="color:var(--primary)">R$ {{ number_format($pedido->valor_final, 2, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Pagamentos -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><i class="bi bi-wallet2 me-2" style="color:var(--success)"></i>Pagamentos</h6>
                @if($pedido->saldo > 0 && $pedido->status !== 'cancelado')
                <a href="{{ route('pagamentos.create') }}?pedido_id={{ $pedido->id }}" class="btn btn-sm btn-success rounded-pill px-3">
                    <i class="bi bi-plus me-1"></i> Registrar Pagamento
                </a>
                @endif
            </div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead>
                        <tr style="background:#f0fdf4;">
                            <th>Data</th>
                            <th>Tipo</th>
                            <th>Forma</th>
                            <th class="text-end">Valor</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pedido->pagamentos as $pgto)
                        <tr>
                            <td>{{ $pgto->data_pagamento->format('d/m/Y') }}</td>
                            <td>
                                @if($pgto->tipo === 'entrada')
                                    <span class="badge bg-warning text-dark rounded-pill">Entrada</span>
                                @elseif($pgto->tipo === 'total')
                                    <span class="badge bg-success rounded-pill">Total</span>
                                @else
                                    <span class="badge bg-info text-dark rounded-pill">Complemento</span>
                                @endif
                            </td>
                            <td>{{ \App\Models\Pagamento::formasLabels()[$pgto->forma_pagamento] ?? $pgto->forma_pagamento }}</td>
                            <td class="text-end fw-bold text-success">R$ {{ number_format($pgto->valor, 2, ',', '.') }}</td>
                            <td>
                                <form action="{{ route('pagamentos.destroy', $pgto) }}" method="POST" class="d-inline" onsubmit="return confirm('Remover pagamento?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger rounded-circle" style="width:28px; height:28px; padding:0;"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Nenhum pagamento registrado.</td></tr>
                        @endforelse
                    </tbody>
                    @if($pedido->pagamentos->count() > 0)
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-end fw-bold">Total Pago:</td>
                            <td class="text-end fw-bold text-success">R$ {{ number_format($pedido->total_pago, 2, ',', '.') }}</td>
                            <td></td>
                        </tr>
                        @if($pedido->saldo > 0)
                        <tr style="background:#fef3c7;">
                            <td colspan="3" class="text-end fw-bold">Saldo em Aberto:</td>
                            <td class="text-end fw-bold text-danger">R$ {{ number_format($pedido->saldo, 2, ',', '.') }}</td>
                            <td></td>
                        </tr>
                        @endif
                    </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>

    <!-- Coluna Lateral -->
    <div class="col-lg-4">
        <!-- Info Cliente -->
        <div class="card mb-3">
            <div class="card-body">
                <h6 class="fw-bold text-muted mb-3"><i class="bi bi-person-fill me-1"></i> Cliente</h6>
                <p class="mb-1 fw-bold fs-6">{{ $pedido->cliente_nome ?? $pedido->cliente->nome }}</p>
                <p class="mb-1 small"><i class="bi bi-phone me-1 text-success"></i>{{ $pedido->cliente_telefone ?? $pedido->cliente->telefone ?? '—' }}</p>
                @if($pedido->cliente->email ?? null)
                <p class="mb-0 small"><i class="bi bi-envelope me-1 text-primary"></i>{{ $pedido->cliente->email }}</p>
                @endif
            </div>
        </div>

        <!-- Status -->
        <div class="card mb-3">
            <div class="card-body">
                <h6 class="fw-bold text-muted mb-2"><i class="bi bi-flag me-1"></i> Status</h6>
                <span class="badge badge-status-{{ $pedido->status }} rounded-pill fs-6 mb-2">{{ ucfirst($pedido->status) }}</span>
                @if($pedido->observacoes)
                <hr>
                <p class="small mb-0 text-muted">{{ $pedido->observacoes }}</p>
                @endif
            </div>
        </div>

        <!-- Entrega -->
        <div class="card">
            <div class="card-body">
                <h6 class="fw-bold text-muted mb-2"><i class="bi bi-truck me-1"></i> Entrega</h6>
                @if($pedido->tem_entrega && $pedido->entrega)
                    @php $e = $pedido->entrega; @endphp
                    <span class="badge bg-info text-dark rounded-pill mb-2">{{ \App\Models\Entrega::statusLabels()[$e->status] ?? $e->status }}</span>
                    <p class="mb-0 small">
                        {{ $e->logradouro }}{{ $e->numero ? ', ' . $e->numero : '' }}<br>
                        @if($e->complemento) {{ $e->complemento }}<br> @endif
                        @if($e->bairro) {{ $e->bairro }}<br> @endif
                        {{ $e->cidade }} - {{ $e->estado }}
                        @if($e->cep) — CEP: {{ $e->cep }} @endif
                    </p>
                    @if($e->data_entrega)
                    <p class="small mt-2 text-success mb-0"><i class="bi bi-check-circle me-1"></i>Entregue em {{ $e->data_entrega->format('d/m/Y') }}</p>
                    @endif
                    <div class="mt-2">
                        <a href="{{ route('entregas.edit', $e) }}" class="btn btn-sm btn-outline-warning rounded-pill">
                            <i class="bi bi-pencil me-1"></i>Atualizar Entrega
                        </a>
                    </div>
                @elseif($pedido->tem_entrega)
                    <p class="text-muted small">Entrega solicitada, mas sem endereço cadastrado.</p>
                    <a href="{{ route('entregas.create') }}?pedido_id={{ $pedido->id }}" class="btn btn-sm btn-primary rounded-pill">
                        <i class="bi bi-plus-lg"></i> Cadastrar Endereço
                    </a>
                @else
                    <p class="text-muted small mb-0"><i class="bi bi-person-walking me-1"></i>Retirada pelo cliente.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
