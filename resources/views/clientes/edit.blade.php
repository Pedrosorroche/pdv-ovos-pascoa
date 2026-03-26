@extends('layouts.app')
@section('title', 'Editar Cliente')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-pencil me-2"></i>Editar Cliente</h2>
    <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Voltar</a>
</div>

<div class="card" style="max-width:600px">
    <div class="card-body">
        <form action="{{ route('clientes.update', $cliente) }}" method="POST">
            @csrf @method('PUT')
            @include('clientes._form')
            <div class="mt-3">
                <button type="submit" class="btn btn-warning"><i class="bi bi-check-lg me-1"></i> Atualizar</button>
            </div>
        </form>
    </div>
</div>
@endsection
