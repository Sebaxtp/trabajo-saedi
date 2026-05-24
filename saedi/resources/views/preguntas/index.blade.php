{{-- 
    Listado de Preguntas - SAEDI
    CRUD 2: Lista las preguntas de una encuesta
    con filtrado por tipo (multiple, likert, abierta).
--}}

<x-app-layout>
    <x-slot name="header">Preguntas: {{ $encuesta->titulo }}</x-slot>
    <x-slot name="title">Preguntas</x-slot>
    <x-slot name="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('encuestas.index') }}">Encuestas</a></li>
        <li class="breadcrumb-item"><a href="{{ route('encuestas.show', $encuesta) }}">{{ Str::limit($encuesta->titulo, 20) }}</a></li>
        <li class="breadcrumb-item active">Preguntas</li>
    </x-slot>

    <!-- ═══ Toolbar ═══ -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <!-- Filtro por tipo -->
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('encuestas.preguntas.index', $encuesta) }}" 
               class="btn btn-sm {{ !$tipo ? 'btn-saedi' : 'btn-outline-saedi' }}">
                Todas
            </a>
            <a href="{{ route('encuestas.preguntas.index', ['encuesta' => $encuesta, 'tipo' => 'multiple']) }}"
               class="btn btn-sm {{ $tipo === 'multiple' ? 'btn-primary' : 'btn-outline-primary' }}">
                <i class="bi bi-list-ul me-1"></i> Opción Múltiple
            </a>
            <a href="{{ route('encuestas.preguntas.index', ['encuesta' => $encuesta, 'tipo' => 'likert']) }}"
               class="btn btn-sm {{ $tipo === 'likert' ? 'btn-info' : 'btn-outline-info' }}">
                <i class="bi bi-sliders me-1"></i> Likert
            </a>
            <a href="{{ route('encuestas.preguntas.index', ['encuesta' => $encuesta, 'tipo' => 'abierta']) }}"
               class="btn btn-sm {{ $tipo === 'abierta' ? 'btn-success' : 'btn-outline-success' }}">
                <i class="bi bi-chat-text me-1"></i> Abierta
            </a>
        </div>

        <a href="{{ route('encuestas.preguntas.create', $encuesta) }}" class="btn btn-saedi">
            <i class="bi bi-plus-lg me-1"></i> Nueva Pregunta
        </a>
    </div>

    <!-- ═══ Lista de Preguntas ═══ -->
    <div class="saedi-card">
        <div class="card-body p-0">
            @if($preguntas->isEmpty())
                <div class="empty-state">
                    <i class="bi bi-question-circle"></i>
                    <h5 class="mt-2">No hay preguntas</h5>
                    <p class="text-muted">{{ $tipo ? 'No hay preguntas de tipo "' . $tipo . '".' : 'Agrega preguntas a esta encuesta.' }}</p>
                    <a href="{{ route('encuestas.preguntas.create', $encuesta) }}" class="btn btn-saedi btn-sm mt-2">
                        <i class="bi bi-plus-lg me-1"></i> Crear Pregunta
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table saedi-table mb-0">
                        <thead>
                            <tr>
                                <th style="width:50px;">Orden</th>
                                <th>Enunciado</th>
                                <th>Tipo</th>
                                <th>Opciones</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($preguntas as $pregunta)
                                @php
                                    $tipoLabels = ['multiple' => 'Opción Múltiple', 'likert' => 'Escala Likert', 'abierta' => 'Respuesta Abierta'];
                                    $tipoColors = ['multiple' => 'primary', 'likert' => 'info', 'abierta' => 'success'];
                                @endphp
                                <tr>
                                    <td class="text-center fw-semibold">{{ $pregunta->orden }}</td>
                                    <td class="fw-semibold">{{ $pregunta->enunciado }}</td>
                                    <td>
                                        <span class="badge bg-{{ $tipoColors[$pregunta->tipo] ?? 'secondary' }}">
                                            {{ $tipoLabels[$pregunta->tipo] ?? $pregunta->tipo }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($pregunta->tipo === 'multiple' && $pregunta->opciones)
                                            <small class="text-muted">{{ implode(', ', $pregunta->opciones) }}</small>
                                        @elseif($pregunta->tipo === 'likert')
                                            <small class="text-muted">Escala 1-5</small>
                                        @else
                                            <small class="text-muted">Texto libre</small>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <div class="d-flex gap-1 justify-content-end">
                                            <a href="{{ route('encuestas.preguntas.edit', [$encuesta, $pregunta]) }}" class="btn btn-sm btn-outline-warning">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('encuestas.preguntas.destroy', [$encuesta, $pregunta]) }}" method="POST"
                                                  onsubmit="return confirm('¿Eliminar esta pregunta?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="p-3">
                    {{ $preguntas->appends(['tipo' => $tipo])->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- Back link -->
    <div class="mt-3">
        <a href="{{ route('encuestas.show', $encuesta) }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Volver a la Encuesta
        </a>
    </div>
</x-app-layout>
