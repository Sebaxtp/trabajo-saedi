{{-- 
    Listado de Encuestas - SAEDI
    CRUD 1: Muestra todas las encuestas con filtrado por estado,
    acciones de ver, editar y eliminar.
--}}

<x-app-layout>
    <x-slot name="header">Gestión de Encuestas</x-slot>
    <x-slot name="title">Encuestas</x-slot>
    <x-slot name="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">Encuestas</li>
    </x-slot>

    <!-- ═══ Toolbar ═══ -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <!-- Filtro por estado -->
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('encuestas.index') }}" 
               class="btn btn-sm {{ !$estado ? 'btn-saedi' : 'btn-outline-saedi' }}">
                Todas
            </a>
            <a href="{{ route('encuestas.index', ['estado' => 'borrador']) }}" 
               class="btn btn-sm {{ $estado === 'borrador' ? 'btn-warning' : 'btn-outline-warning' }}">
                <i class="bi bi-pencil me-1"></i> Borrador
            </a>
            <a href="{{ route('encuestas.index', ['estado' => 'activa']) }}" 
               class="btn btn-sm {{ $estado === 'activa' ? 'btn-success' : 'btn-outline-success' }}">
                <i class="bi bi-broadcast me-1"></i> Activa
            </a>
            <a href="{{ route('encuestas.index', ['estado' => 'cerrada']) }}" 
               class="btn btn-sm {{ $estado === 'cerrada' ? 'btn-danger' : 'btn-outline-danger' }}">
                <i class="bi bi-lock me-1"></i> Cerrada
            </a>
        </div>

        <!-- Botón crear -->
        <a href="{{ route('encuestas.create') }}" class="btn btn-saedi">
            <i class="bi bi-plus-lg me-1"></i> Nueva Encuesta
        </a>
    </div>

    <!-- ═══ Tabla de Encuestas ═══ -->
    <div class="saedi-card">
        <div class="card-body p-0">
            @if($encuestas->isEmpty())
                <div class="empty-state">
                    <i class="bi bi-clipboard2"></i>
                    <h5 class="mt-2">No hay encuestas</h5>
                    <p class="text-muted">{{ $estado ? 'No hay encuestas con estado "' . $estado . '".' : 'Comienza creando tu primera encuesta.' }}</p>
                    <a href="{{ route('encuestas.create') }}" class="btn btn-saedi btn-sm mt-2">
                        <i class="bi bi-plus-lg me-1"></i> Crear Encuesta
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table saedi-table mb-0" id="tabla-encuestas">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Título</th>
                                <th>Estado</th>
                                <th>Apertura</th>
                                <th>Cierre</th>
                                <th>Respuestas</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($encuestas as $encuesta)
                                <tr>
                                    <td class="text-muted">{{ $encuesta->id }}</td>
                                    <td>
                                        <div class="fw-semibold">{{ $encuesta->titulo }}</div>
                                        @if($encuesta->descripcion)
                                            <small class="text-muted">{{ Str::limit($encuesta->descripcion, 60) }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $encuesta->estado }} rounded-pill px-3">
                                            {{ ucfirst($encuesta->estado) }}
                                        </span>
                                    </td>
                                    <td style="font-size:.85rem;">{{ $encuesta->fecha_apertura->format('d/m/Y H:i') }}</td>
                                    <td style="font-size:.85rem;">{{ $encuesta->fecha_cierre->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <span class="fw-semibold">{{ $encuesta->respuestas_encuesta_count }}</span>
                                    </td>
                                    <td class="text-end">
                                        <div class="d-flex gap-1 justify-content-end">
                                            <a href="{{ route('encuestas.show', $encuesta) }}" class="btn btn-sm btn-outline-primary" title="Ver">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('encuestas.edit', $encuesta) }}" class="btn btn-sm btn-outline-warning" title="Editar">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="{{ route('encuestas.reporte', $encuesta) }}" class="btn btn-sm btn-outline-info" title="Reporte">
                                                <i class="bi bi-bar-chart"></i>
                                            </a>
                                            <form action="{{ route('encuestas.destroy', $encuesta) }}" method="POST" 
                                                  onsubmit="return confirm('¿Estás seguro de eliminar esta encuesta? Se eliminarán todas sus preguntas y respuestas.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Paginación -->
                <div class="p-3">
                    {{ $encuestas->appends(['estado' => $estado])->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
