{{--
    Detalle de una Respuesta - SAEDI
    Muestra cada respuesta individual vinculada a su pregunta.
--}}

<x-app-layout>
    <x-slot name="header">Respuesta #{{ $respuesta->id }}</x-slot>
    <x-slot name="title">Detalle de respuesta</x-slot>
    <x-slot name="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('encuestas.respuestas.index', $encuesta) }}">Respuestas</a></li>
        <li class="breadcrumb-item active">#{{ $respuesta->id }}</li>
    </x-slot>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="saedi-card mb-4">
                <div class="card-header"><i class="bi bi-info-circle me-2"></i>Metadatos del envío</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-sm-4">
                            <div class="text-muted" style="font-size:.75rem;text-transform:uppercase;">Encuesta</div>
                            <div class="fw-semibold">{{ $encuesta->titulo }}</div>
                        </div>
                        <div class="col-sm-4">
                            <div class="text-muted" style="font-size:.75rem;text-transform:uppercase;">IP</div>
                            <div class="fw-semibold"><code>{{ $respuesta->ip_address }}</code></div>
                        </div>
                        <div class="col-sm-4">
                            <div class="text-muted" style="font-size:.75rem;text-transform:uppercase;">Fecha</div>
                            <div class="fw-semibold">{{ $respuesta->created_at->format('d/m/Y H:i:s') }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="saedi-card">
                <div class="card-header"><i class="bi bi-chat-left-text me-2"></i>Respuestas por pregunta</div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @forelse($respuesta->respuestasPregunta as $rp)
                            <div class="list-group-item py-3">
                                <div class="text-muted mb-1" style="font-size:.75rem;">
                                    {{ $rp->pregunta?->tipo ? ucfirst($rp->pregunta->tipo) : 'Pregunta' }}
                                </div>
                                <div class="fw-semibold mb-1">{{ $rp->pregunta?->enunciado ?? 'Pregunta eliminada' }}</div>
                                <div class="p-2 rounded" style="background:var(--saedi-body-bg);">{{ $rp->valor }}</div>
                            </div>
                        @empty
                            <div class="empty-state py-4">
                                <p class="mb-0">No hay respuestas registradas en este envío.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="saedi-card">
                <div class="card-header">Acciones</div>
                <div class="card-body d-grid gap-2">
                    <a href="{{ route('encuestas.respuestas.index', $encuesta) }}" class="btn btn-outline-saedi btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> Volver al listado
                    </a>
                    <form action="{{ route('encuestas.respuestas.destroy', [$encuesta, $respuesta]) }}" method="POST"
                          onsubmit="return confirm('¿Eliminar esta respuesta?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                            <i class="bi bi-trash me-1"></i> Eliminar respuesta
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
