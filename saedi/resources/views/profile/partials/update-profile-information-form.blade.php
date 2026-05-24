<p class="text-muted small mb-3">Actualice su nombre y correo electrónico de acceso.</p>

<form id="send-verification" method="post" action="{{ route('verification.send') }}">
    @csrf
</form>

<form method="post" action="{{ route('profile.update') }}">
    @csrf
    @method('patch')

    <div class="mb-3">
        <x-input-label for="name" value="Nombre" />
        <x-text-input id="name" name="name" type="text" class="@error('name') is-invalid @enderror" :value="old('name', $user->name)" required autofocus autocomplete="name" />
        <x-input-error :messages="$errors->get('name')" />
    </div>

    <div class="mb-3">
        <x-input-label for="email" value="Correo electrónico" />
        <x-text-input id="email" name="email" type="email" class="@error('email') is-invalid @enderror" :value="old('email', $user->email)" required autocomplete="username" />
        <x-input-error :messages="$errors->get('email')" />

        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
            <p class="small text-muted mt-2 mb-0">
                Su correo no está verificado.
                <button form="send-verification" class="btn btn-link btn-sm p-0 align-baseline">Reenviar verificación</button>
            </p>
            @if (session('status') === 'verification-link-sent')
                <p class="small text-success mt-1 mb-0">Enlace de verificación enviado.</p>
            @endif
        @endif
    </div>

    <div class="d-flex align-items-center gap-3">
        <button type="submit" class="btn btn-saedi btn-sm">Guardar cambios</button>
        @if (session('status') === 'profile-updated')
            <span class="small text-success">Guardado.</span>
        @endif
    </div>
</form>
