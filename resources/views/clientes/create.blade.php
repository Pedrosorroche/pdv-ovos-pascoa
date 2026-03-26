@extends('layouts.app')
@section('title', 'Novo Cliente')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-person-plus me-2"></i>Novo Cliente</h2>
    <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Voltar</a>
</div>

<div class="card" style="max-width:600px">
    <div class="card-body">
        <form action="{{ route('clientes.store') }}" method="POST">
            @csrf
            @include('clientes._form')
            <div class="mt-3">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> Salvar</button>
            </div>
        </form>
    </div>
</div>
@endsection
