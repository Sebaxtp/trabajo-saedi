<p class="text-muted small mb-3">Use una contraseña larga y segura.</p>

<form method="post" action="{{ route('password.update') }}">
    @csrf
    @method('put')

    <div class="mb-3">
        <x-input-label for="update_password_current_password" value="Contraseña actual" />
        <x-text-input id="update_password_current_password" name="current_password" type="password" class="{{ $errors->updatePassword->has('current_password') ? 'is-invalid' : '' }}" autocomplete="current-password" />
        <x-input-error :messages="$errors->updatePassword->get('current_password')" />
    </div>

    <div class="mb-3">
        <x-input-label for="update_password_password" value="Nueva contraseña" />
        <x-text-input id="update_password_password" name="password" type="password" class="{{ $errors->updatePassword->has('password') ? 'is-invalid' : '' }}" autocomplete="new-password" />
        <x-input-error :messages="$errors->updatePassword->get('password')" />
    </div>

    <div class="mb-3">
        <x-input-label for="update_password_password_confirmation" value="Confirmar nueva contraseña" />
        <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" />
        <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" />
    </div>

    <div class="d-flex align-items-center gap-3">
        <button type="submit" class="btn btn-saedi btn-sm">Actualizar contraseña</button>
        @if (session('status') === 'password-updated')
            <span class="small text-success">Contraseña actualizada.</span>
        @endif
    </div>
</form>
