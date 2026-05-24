{{--
    Acceso Jump - SAEDI
    Códigos QR para escanear con Jump Desktop y probar la app en el móvil.
    Configure APP_URL con la IP de su PC (ej: http://192.168.1.10:8000).
--}}

<x-app-layout>
    <x-slot name="header">Acceso Jump (QR)</x-slot>
    <x-slot name="title">Acceso Jump</x-slot>
    <x-slot name="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">Acceso Jump</li>
    </x-slot>

    <div class="alert alert-info saedi-alert mb-4">
        <i class="bi bi-phone"></i>
        <div>
            <strong>Simulación con Jump Desktop</strong>
            <p class="mb-0 mt-1" style="font-size:.9rem;">
                1. Ejecute <code>php artisan serve --host=0.0.0.0 --port=8000</code><br>
                2. En <code>.env</code> configure <code>APP_URL=http://SU_IP_LOCAL:8000</code> (no use localhost).<br>
                3. Escanee el QR con Jump en su celular (misma red Wi‑Fi).
            </p>
            <p class="mb-0 mt-2" style="font-size:.85rem;">
                URL base actual: <strong>{{ config('app.url') }}</strong>
            </p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="saedi-card h-100">
                <div class="card-header"><i class="bi bi-house me-2"></i>Inicio SAEDI</div>
                <div class="card-body">
                    <x-qr-code :url="$urlInicio" id="qr-inicio" />
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="saedi-card h-100">
                <div class="card-header"><i class="bi bi-box-arrow-in-right me-2"></i>Login administrador</div>
                <div class="card-body">
                    <x-qr-code :url="$urlLogin" id="qr-login" />
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="saedi-card h-100">
                <div class="card-header"><i class="bi bi-speedometer2 me-2"></i>Dashboard</div>
                <div class="card-body">
                    <x-qr-code :url="$urlDashboard" id="qr-dashboard" />
                    <p class="text-muted text-center mt-2 mb-0" style="font-size:.75rem;">Requiere sesión iniciada en el móvil.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="saedi-card mt-4">
        <div class="card-header"><i class="bi bi-clipboard2-check me-2"></i>Encuestas activas — QR para responder</div>
        <div class="card-body">
            @if($encuestasActivas->isEmpty())
                <div class="empty-state py-3">
                    <p class="mb-0">No hay encuestas en estado <strong>activa</strong>. Cree una y actívela para generar su QR.</p>
                    <a href="{{ route('encuestas.create') }}" class="btn btn-saedi btn-sm mt-3">Crear encuesta</a>
                </div>
            @else
                <div class="row g-4">
                    @foreach($encuestasActivas as $enc)
                        <div class="col-md-6 col-lg-4">
                            <div class="border rounded p-3 h-100">
                                <h6 class="fw-semibold mb-2">{{ Str::limit($enc->titulo, 40) }}</h6>
                                <x-qr-code :url="route('respuestas.crear', $enc)" :id="'qr-enc-'.$enc->id" :size="160" />
                                <div class="d-flex gap-2 mt-3">
                                    <a href="{{ route('encuestas.show', $enc) }}" class="btn btn-sm btn-outline-saedi flex-grow-1">Administrar</a>
                                    <a href="{{ route('jump.encuesta', $enc) }}" class="btn btn-sm btn-outline-secondary">Pantalla QR</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
