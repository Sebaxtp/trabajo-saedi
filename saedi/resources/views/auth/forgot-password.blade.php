<x-guest-layout>
    <h2 class="h5 fw-bold text-center mb-1">Recuperar contraseña</h2>
    <p class="text-muted text-center small mb-4">
        Ingrese su correo y le enviaremos un enlace para restablecer la contraseña.
    </p>

    <x-auth-session-status class="mb-3" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="mb-3">
            <x-input-label for="email" value="Correo electrónico" />
            <x-text-input id="email" class="@error('email') is-invalid @enderror" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <button type="submit" class="btn btn-saedi-guest w-100 mb-3">Enviar enlace</button>
        <p class="text-center small mb-0"><a href="{{ route('login') }}">Volver al inicio de sesión</a></p>
    </form>
</x-guest-layout>
