@extends('layouts.app')
@section('title', 'Entrega - Pedido #' . $entrega->pedido_id)
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-truck me-2"></i>Entrega — Pedido #{{ $entrega->pedido_id }}</h2>
    <div class="d-flex gap-2">
        <a href="{{ route('entregas.edit', $entrega) }}" class="btn btn-warning"><i class="bi bi-pencil me-1"></i> Editar</a>
        <a href="{{ route('entregas.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Voltar</a>
    </div>
</div>

<div class="card" style="max-width:600px">
    <div class="card-body">
        <p class="mb-1"><strong>Cliente:</strong> {{ $entrega->pedido->cliente->nome }}</p>
        <p class="mb-3">
            <strong>Status:</strong>
            @if($entrega->status === 'entregue')
                <span class="badge bg-success">Entregue</span>
            @elseif($entrega->status === 'saiu_para_entrega')
                <span class="badge bg-info text-dark">Saiu para Entrega</span>
            @else
                <span class="badge bg-warning text-dark">Pendente</span>
            @endif
        </p>
        <hr>
        <h6 class="text-muted">Endereço de Entrega</h6>
        <address class="mb-0">
            {{ $entrega->logradouro }}{{ $entrega->numero ? ', '.$entrega->numero : '' }}<br>
            @if($entrega->complemento){{ $entrega->complemento }}<br>@endif
            @if($entrega->bairro){{ $entrega->bairro }}<br>@endif
            {{ $entrega->cidade }} - {{ $entrega->estado }}
            @if($entrega->cep)<br>CEP: {{ $entrega->cep }}@endif
        </address>
        @if($entrega->data_entrega)
        <p class="mt-3 mb-0 text-success"><i class="bi bi-check-circle me-1"></i>Entregue em: {{ $entrega->data_entrega->format('d/m/Y H:i') }}</p>
        @endif
        @if($entrega->observacoes)
        <hr>
        <p class="mb-0 small text-muted">{{ $entrega->observacoes }}</p>
        @endif
    </div>
</div>
@endsection
