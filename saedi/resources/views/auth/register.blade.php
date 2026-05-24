<x-guest-layout>
    <h2 class="h5 fw-bold text-center mb-1">Registrarse</h2>
    <p class="text-muted text-center small mb-4">Cree su cuenta de administrador</p>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-3">
            <x-input-label for="name" value="Nombre completo" />
            <x-text-input id="name" class="@error('name') is-invalid @enderror" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" />
        </div>

        <div class="mb-3">
            <x-input-label for="email" value="Correo electrónico" />
            <x-text-input id="email" class="@error('email') is-invalid @enderror" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div class="mb-3">
            <x-input-label for="password" value="Contraseña" />
            <x-text-input id="password" class="@error('password') is-invalid @enderror" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div class="mb-3">
            <x-input-label for="password_confirmation" value="Confirmar contraseña" />
            <x-text-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" />
        </div>

        <button type="submit" class="btn btn-saedi-guest w-100 mb-3">Registrarse</button>

        <p class="text-center small mb-0">
            <a href="{{ route('login') }}">¿Ya tiene cuenta? Inicie sesión</a>
        </p>
    </form>
</x-guest-layout>
