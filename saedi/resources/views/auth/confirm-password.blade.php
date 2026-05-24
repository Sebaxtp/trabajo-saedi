<x-guest-layout>
    <h2 class="h5 fw-bold text-center mb-1">Confirmar contraseña</h2>
    <p class="text-muted text-center small mb-4">Esta es una zona segura. Confirme su contraseña para continuar.</p>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <div class="mb-3">
            <x-input-label for="password" value="Contraseña" />
            <x-text-input id="password" class="@error('password') is-invalid @enderror" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <button type="submit" class="btn btn-saedi-guest w-100">Confirmar</button>
    </form>
</x-guest-layout>
