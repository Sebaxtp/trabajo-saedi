{{--
    Listado de Respuestas - SAEDI
    CRUD 3: Administración de respuestas recolectadas por encuesta.
--}}

<x-app-layout>
    <x-slot name="header">Respuestas: {{ $encuesta->titulo }}</x-slot>
    <x-slot name="title">Respuestas</x-slot>
    <x-slot name="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('encuestas.show', $encuesta) }}">{{ Str::limit($encuesta->titulo, 25) }}</a></li>
        <li class="breadcrumb-item active">Respuestas</li>
    </x-slot>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <p class="text-muted mb-0" style="font-size:.9rem;">
            <i class="bi bi-info-circle me-1"></i>
            Cada fila representa un envío único (control por IP y sesión en el formulario público).
        </p>
        <div class="d-flex gap-2">
            <a href="{{ route('encuestas.reporte', $encuesta) }}" class="btn btn-sm btn-outline-success">
                <i class="bi bi-bar-chart me-1"></i> Reporte
            </a>
            <a href="{{ route('encuestas.export.csv', $encuesta) }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-download me-1"></i> CSV
            </a>
        </div>
    </div>

    <div class="saedi-card">
        <div class="card-body p-0">
            @if($respuestas->isEmpty())
                <div class="empty-state">
                    <i class="bi bi-inbox"></i>
                    <h5>Sin respuestas</h5>
                    <p class="text-muted">Comparte el enlace público o el código QR para recolectar datos.</p>
                    @if($encuesta->estado === 'activa')
                        <a href="{{ route('jump.encuesta', $encuesta) }}" class="btn btn-outline-saedi btn-sm mt-2">
                            <i class="bi bi-qr-code me-1"></i> Ver QR Jump
                        </a>
                    @endif
                </div>
            @else
                <div class="table-responsive">
                    <table class="table saedi-table mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>IP</th>
                                <th>Fecha</th>
                                <th>Preguntas respondidas</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($respuestas as $respuesta)
                                <tr>
                                    <td>{{ $respuesta->id }}</td>
                                    <td><code>{{ $respuesta->ip_address }}</code></td>
                                    <td style="font-size:.85rem;">{{ $respuesta->created_at->format('d/m/Y H:i') }}</td>
                                    <td>{{ $respuesta->respuestasPregunta->count() }} / {{ $encuesta->preguntas->count() }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('encuestas.respuestas.show', [$encuesta, $respuesta]) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i> Detalle
                                        </a>
                                        <form action="{{ route('encuestas.respuestas.destroy', [$encuesta, $respuesta]) }}" method="POST" class="d-inline"
                                              onsubmit="return confirm('¿Eliminar esta respuesta?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-3">{{ $respuestas->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
