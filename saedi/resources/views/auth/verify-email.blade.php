<x-guest-layout>
    <h2 class="h5 fw-bold text-center mb-1">Verificar correo</h2>
    <p class="text-muted text-center small mb-4">
        Revise su bandeja de entrada. Si no recibió el correo, puede solicitar otro enlace.
    </p>

    @if (session('status') === 'verification-link-sent')
        <div class="alert alert-success small">Se envió un nuevo enlace de verificación.</div>
    @endif

    <form method="POST" action="{{ route('verification.send') }}" class="mb-3">
        @csrf
        <button type="submit" class="btn btn-saedi-guest w-100">Reenviar correo de verificación</button>
    </form>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-outline-secondary w-100 btn-sm">Cerrar sesión</button>
    </form>
</x-guest-layout>
