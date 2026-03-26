@extends('layouts.app')
@section('title', 'Editar Entrega')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-pencil me-2"></i>Editar Entrega — Pedido #{{ $entrega->pedido_id }}</h2>
    <a href="{{ route('entregas.show', $entrega) }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Voltar</a>
</div>

<div class="card" style="max-width:600px">
    <div class="card-body">
        <form action="{{ route('entregas.update', $entrega) }}" method="POST">
            @csrf @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-bold">Status da Entrega <span class="text-danger">*</span></label>
                <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                    @foreach(\App\Models\Entrega::statusLabels() as $val => $label)
                        <option value="{{ $val }}" {{ old('status', $entrega->status) == $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Data de Entrega</label>
                <input type="datetime-local" name="data_entrega" class="form-control"
                       value="{{ old('data_entrega', $entrega->data_entrega?->format('Y-m-d\TH:i')) }}">
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Logradouro <span class="text-danger">*</span></label>
                <input type="text" name="logradouro" class="form-control @error('logradouro') is-invalid @enderror"
                       value="{{ old('logradouro', $entrega->logradouro) }}" required>
                @error('logradouro')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="row g-2 mb-3">
                <div class="col-4">
                    <label class="form-label fw-bold">Número</label>
                    <input type="text" name="numero" class="form-control" value="{{ old('numero', $entrega->numero) }}">
                </div>
                <div class="col-8">
                    <label class="form-label fw-bold">Complemento</label>
                    <input type="text" name="complemento" class="form-control" value="{{ old('complemento', $entrega->complemento) }}">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Bairro</label>
                <input type="text" name="bairro" class="form-control" value="{{ old('bairro', $entrega->bairro) }}">
            </div>
            <div class="row g-2 mb-3">
                <div class="col-8">
                    <label class="form-label fw-bold">Cidade <span class="text-danger">*</span></label>
                    <input type="text" name="cidade" class="form-control @error('cidade') is-invalid @enderror"
                           value="{{ old('cidade', $entrega->cidade) }}" required>
                    @error('cidade')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-4">
                    <label class="form-label fw-bold">Estado</label>
                    <input type="text" name="estado" class="form-control" value="{{ old('estado', $entrega->estado) }}" maxlength="2">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">CEP</label>
                <input type="text" name="cep" class="form-control" value="{{ old('cep', $entrega->cep) }}" maxlength="9">
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Observações</label>
                <textarea name="observacoes" class="form-control" rows="2">{{ old('observacoes', $entrega->observacoes) }}</textarea>
            </div>

            <button type="submit" class="btn btn-warning"><i class="bi bi-check-lg me-1"></i> Atualizar Entrega</button>
        </form>
    </div>
</div>
@endsection
