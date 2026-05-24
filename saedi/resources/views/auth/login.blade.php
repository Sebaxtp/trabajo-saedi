<x-guest-layout>
    <h2 class="h5 fw-bold text-center mb-1">Iniciar sesión</h2>
    <p class="text-muted text-center small mb-4">Accede al panel de administración SAEDI</p>

    <x-auth-session-status class="mb-3" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <x-input-label for="email" value="Correo electrónico" />
            <x-text-input id="email" class="@error('email') is-invalid @enderror" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div class="mb-3">
            <x-input-label for="password" value="Contraseña" />
            <x-text-input id="password" class="@error('password') is-invalid @enderror" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div class="mb-3 form-check">
            <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
            <label for="remember_me" class="form-check-label small">Recordarme</label>
        </div>

        <button type="submit" class="btn btn-saedi-guest w-100 mb-3">Entrar</button>

        <div class="d-flex justify-content-between small">
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}">¿Olvidó su contraseña?</a>
            @endif
            @if (Route::has('register'))
                <a href="{{ route('register') }}">Crear cuenta</a>
            @endif
        </div>
    </form>
</x-guest-layout>
