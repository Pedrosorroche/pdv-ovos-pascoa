@extends('layouts.app')
@section('title', 'Atualizar Pedido #' . $pedido->id)
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0" style="font-weight:800;">Atualizar Pedido #{{ $pedido->id }}</h2>
        <p class="text-muted mb-0 small">Alterar status e observações</p>
    </div>
    <a href="{{ route('pedidos.show', $pedido) }}" class="btn btn-outline-secondary rounded-pill px-3"><i class="bi bi-arrow-left me-1"></i> Voltar</a>
</div>

<div class="card" style="max-width:500px">
    <div class="card-body">
        <form action="{{ route('pedidos.update', $pedido) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-bold">Status do Pedido</label>
                <select name="status" class="form-select" required>
                    @foreach(['pendente' => 'Pendente', 'confirmado' => 'Confirmado', 'entregue' => 'Entregue', 'cancelado' => 'Cancelado'] as $val => $label)
                        <option value="{{ $val }}" {{ old('status', $pedido->status) == $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Observações</label>
                <textarea name="observacoes" class="form-control" rows="3">{{ old('observacoes', $pedido->observacoes) }}</textarea>
            </div>
            <button type="submit" class="btn btn-warning rounded-pill px-4"><i class="bi bi-check-lg me-1"></i> Atualizar</button>
        </form>
    </div>
</div>
@endsection
