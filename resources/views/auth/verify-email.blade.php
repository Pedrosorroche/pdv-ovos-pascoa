<x-guest-layout>
    <p class="text-muted small mb-3">Obrigado por se cadastrar! Verifique seu e-mail clicando no link que enviamos. Se não recebeu, podemos reenviar.</p>

    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success small">Um novo link de verificação foi enviado para seu e-mail.</div>
    @endif

    <div class="d-flex justify-content-between align-items-center mt-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-envelope me-1"></i> Reenviar E-mail
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-link text-muted small">Sair</button>
        </form>
    </div>
</x-guest-layout>
