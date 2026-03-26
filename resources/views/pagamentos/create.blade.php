@extends('layouts.app')
@section('title', 'Registrar Pagamento')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-cash-coin me-2"></i>Registrar Pagamento</h2>
    <a href="{{ route('pagamentos.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Voltar</a>
</div>

<div class="card" style="max-width:600px">
    <div class="card-body">
        <form action="{{ route('pagamentos.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-bold">Pedido <span class="text-danger">*</span></label>
                <select name="pedido_id" class="form-select @error('pedido_id') is-invalid @enderror" required id="selectPedido">
                    <option value="">Selecione o pedido...</option>
                    @foreach($pedidos as $p)
                        <option value="{{ $p->id }}"
                                data-valor="{{ $p->valor_final }}"
                                data-pago="{{ $p->pagamentos->sum('valor') }}"
                                data-desconto="{{ $p->desconto }}"
                                {{ (old('pedido_id', request('pedido_id')) == $p->id) ? 'selected' : '' }}>
                            #{{ $p->id }} — {{ $p->cliente_nome ?? $p->cliente->nome }} (R$ {{ number_format($p->valor_final, 2, ',', '.') }}{{ $p->desconto > 0 ? ' c/ desc.' : '' }})
                        </option>
                    @endforeach
                </select>
                @error('pedido_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div id="infoPedido" class="alert alert-info small mb-3" style="display:none">
                <strong>Total (c/ desconto):</strong> <span id="infoTotal"></span> |
                <strong>Já pago:</strong> <span id="infoPago"></span> |
                <strong>Faltante:</strong> <span id="infoSaldo" class="text-danger fw-bold"></span>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Valor (R$) <span class="text-danger">*</span></label>
                <input type="number" name="valor" step="0.01" min="0.01"
                       class="form-control @error('valor') is-invalid @enderror"
                       value="{{ old('valor') }}" required>
                @error('valor')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Tipo <span class="text-danger">*</span></label>
                    <select name="tipo" class="form-select @error('tipo') is-invalid @enderror" required>
                        @foreach(\App\Models\Pagamento::tiposLabels() as $val => $label)
                            <option value="{{ $val }}" {{ old('tipo') == $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('tipo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Forma de Pagamento <span class="text-danger">*</span></label>
                    <select name="forma_pagamento" class="form-select @error('forma_pagamento') is-invalid @enderror" required>
                        @foreach(\App\Models\Pagamento::formasLabels() as $val => $label)
                            <option value="{{ $val }}" {{ old('forma_pagamento') == $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('forma_pagamento')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Data do Pagamento <span class="text-danger">*</span></label>
                <input type="date" name="data_pagamento"
                       class="form-control @error('data_pagamento') is-invalid @enderror"
                       value="{{ old('data_pagamento', date('Y-m-d')) }}" required>
                @error('data_pagamento')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Observações</label>
                <textarea name="observacoes" class="form-control" rows="2">{{ old('observacoes') }}</textarea>
            </div>

            <button type="submit" class="btn btn-success btn-lg w-100">
                <i class="bi bi-check-circle me-2"></i>Registrar Pagamento
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
const sel = document.getElementById('selectPedido');
const info = document.getElementById('infoPedido');
function updateInfo() {
    const opt = sel.options[sel.selectedIndex];
    if (!opt.value) { info.style.display = 'none'; return; }
    const total = parseFloat(opt.dataset.valor);
    const pago = parseFloat(opt.dataset.pago);
    const saldo = total - pago;
    const fmt = v => 'R$ ' + v.toFixed(2).replace('.', ',');
    document.getElementById('infoTotal').textContent = fmt(total);
    document.getElementById('infoPago').textContent = fmt(pago);
    document.getElementById('infoSaldo').textContent = fmt(saldo);
    document.querySelector('[name=valor]').value = saldo.toFixed(2);
    info.style.display = '';
}
sel.addEventListener('change', updateInfo);
updateInfo();
</script>
@endpush
