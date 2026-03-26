<div class="mb-3">
    <label class="form-label fw-bold">Nome <span class="text-danger">*</span></label>
    <input type="text" name="nome" class="form-control @error('nome') is-invalid @enderror"
           value="{{ old('nome', $cliente->nome ?? '') }}" required>
    @error('nome')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label class="form-label fw-bold">Telefone / WhatsApp</label>
    <input type="text" name="telefone" class="form-control @error('telefone') is-invalid @enderror"
           value="{{ old('telefone', $cliente->telefone ?? '') }}" placeholder="(11) 99999-9999">
    @error('telefone')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label class="form-label fw-bold">E-mail</label>
    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
           value="{{ old('email', $cliente->email ?? '') }}">
    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label class="form-label fw-bold">Observações</label>
    <textarea name="observacoes" class="form-control" rows="3">{{ old('observacoes', $cliente->observacoes ?? '') }}</textarea>
</div>
