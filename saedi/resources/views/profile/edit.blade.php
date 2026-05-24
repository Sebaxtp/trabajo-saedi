{{-- Perfil de usuario - SAEDI --}}
<x-app-layout>
    <x-slot name="header">Mi Perfil</x-slot>
    <x-slot name="title">Perfil</x-slot>
    <x-slot name="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">Perfil</li>
    </x-slot>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="saedi-card">
                <div class="card-header">Información de la cuenta</div>
                <div class="card-body">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="saedi-card mb-4">
                <div class="card-header">Actualizar contraseña</div>
                <div class="card-body">
                    @include('profile.partials.update-password-form')
                </div>
            </div>
            <div class="saedi-card border-danger">
                <div class="card-header text-danger">Eliminar cuenta</div>
                <div class="card-body">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
