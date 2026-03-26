<x-guest-layout>
    <p class="text-muted small mb-3">Esqueceu a senha? Informe seu e-mail e enviaremos um link para redefinição.</p>

    @if (session('status'))
        <div class="alert alert-success small">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label small fw-bold">E-mail</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror"
                   required autofocus placeholder="seu@email.com">
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2">
            <i class="bi bi-envelope me-1"></i> Enviar Link de Redefinição
        </button>

        <p class="text-center small mt-3 mb-0">
            <a href="{{ route('login') }}">Voltar ao login</a>
        </p>
    </form>
</x-guest-layout>
