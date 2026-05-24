{{-- 
    Detalle de Encuesta - SAEDI
    Muestra la información completa de una encuesta,
    sus preguntas y acciones rápidas.
--}}

<x-app-layout>
    <x-slot name="header">{{ $encuesta->titulo }}</x-slot>
    <x-slot name="title">{{ $encuesta->titulo }}</x-slot>
    <x-slot name="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('encuestas.index') }}">Encuestas</a></li>
        <li class="breadcrumb-item active">{{ Str::limit($encuesta->titulo, 30) }}</li>
    </x-slot>

    <!-- ═══ Info Card ═══ -->
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="saedi-card mb-4">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <span><i class="bi bi-info-circle me-2"></i>Información de la Encuesta</span>
                    <span class="badge badge-{{ $encuesta->estado }} rounded-pill px-3">{{ ucfirst($encuesta->estado) }}</span>
                </div>
                <div class="card-body">
                    @if($encuesta->descripcion)
                        <p class="mb-3">{{ $encuesta->descripcion }}</p>
                    @endif
                    <div class="row g-3">
                        <div class="col-sm-4">
                            <div class="text-muted" style="font-size:.75rem;text-transform:uppercase;">Fecha Apertura</div>
                            <div class="fw-semibold"><i class="bi bi-calendar-event me-1"></i>{{ $encuesta->fecha_apertura->format('d/m/Y H:i') }}</div>
                        </div>
                        <div class="col-sm-4">
                            <div class="text-muted" style="font-size:.75rem;text-transform:uppercase;">Fecha Cierre</div>
                            <div class="fw-semibold"><i class="bi bi-calendar-x me-1"></i>{{ $encuesta->fecha_cierre->format('d/m/Y H:i') }}</div>
                        </div>
                        <div class="col-sm-4">
                            <div class="text-muted" style="font-size:.75rem;text-transform:uppercase;">Total Respuestas</div>
                            <div class="fw-semibold"><i class="bi bi-people me-1"></i>{{ $encuesta->respuestasEncuesta->count() }}</div>
                        </div>
                    </div>

                    @if($encuesta->estado === 'activa')
                        <div class="mt-3 p-3 rounded" style="background:var(--saedi-body-bg);">
                            <div class="text-muted mb-1" style="font-size:.75rem;text-transform:uppercase;">Enlace público para responder</div>
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <input type="text" class="form-control form-control-sm" readonly
                                       value="{{ route('respuestas.crear', $encuesta) }}" id="enlace-publico">
                                <button type="button" class="btn btn-sm btn-outline-saedi" onclick="copiarEnlace()" title="Copiar enlace">
                                    <i class="bi bi-clipboard"></i>
                                </button>
                                <a href="{{ route('jump.encuesta', $encuesta) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="QR pantalla completa">
                                    <i class="bi bi-qr-code"></i>
                                </a>
                            </div>
                            <div class="text-muted mb-2" style="font-size:.75rem;text-transform:uppercase;">Código QR (Jump / móvil)</div>
                            <x-qr-code :url="route('respuestas.crear', $encuesta)" :id="'qr-encuesta-show-'.$encuesta->id" :size="140" />
                        </div>
                    @endif
                </div>
            </div>

            <!-- ═══ Preguntas ═══ -->
            <div class="saedi-card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <span><i class="bi bi-list-check me-2"></i>Preguntas ({{ $encuesta->preguntas->count() }})</span>
                    <a href="{{ route('encuestas.preguntas.create', $encuesta) }}" class="btn btn-sm btn-saedi">
                        <i class="bi bi-plus-lg me-1"></i> Agregar
                    </a>
                </div>
                <div class="card-body p-0">
                    @if($encuesta->preguntas->isEmpty())
                        <div class="empty-state">
                            <i class="bi bi-question-circle"></i>
                            <h6>No hay preguntas</h6>
                            <p class="text-muted">Agrega preguntas a esta encuesta para comenzar.</p>
                        </div>
                    @else
                        <div class="list-group list-group-flush">
                            @foreach($encuesta->preguntas as $index => $pregunta)
                                <div class="list-group-item d-flex align-items-start gap-3 py-3">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" 
                                         style="width:32px;height:32px;background:var(--saedi-primary);color:#fff;font-size:.8rem;font-weight:600;">
                                        {{ $index + 1 }}
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="fw-semibold">{{ $pregunta->enunciado }}</div>
                                        <div class="d-flex gap-2 mt-1">
                                            @php
                                                $tipoLabels = ['multiple' => 'Opción Múltiple', 'likert' => 'Escala Likert', 'abierta' => 'Respuesta Abierta'];
                                                $tipoColors = ['multiple' => 'primary', 'likert' => 'info', 'abierta' => 'success'];
                                            @endphp
                                            <span class="badge bg-{{ $tipoColors[$pregunta->tipo] ?? 'secondary' }}" style="font-size:.7rem;">
                                                {{ $tipoLabels[$pregunta->tipo] ?? $pregunta->tipo }}
                                            </span>
                                            @if($pregunta->tipo === 'multiple' && $pregunta->opciones)
                                                <span class="text-muted" style="font-size:.75rem;">
                                                    {{ count($pregunta->opciones) }} opciones
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="d-flex gap-1">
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
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- ═══ Sidebar Actions ═══ -->
        <div class="col-lg-4">
            <div class="saedi-card mb-3">
                <div class="card-header"><i class="bi bi-lightning me-2"></i>Acciones Rápidas</div>
                <div class="card-body d-grid gap-2">
                    <a href="{{ route('encuestas.edit', $encuesta) }}" class="btn btn-outline-warning btn-sm">
                        <i class="bi bi-pencil me-2"></i> Editar Encuesta
                    </a>
                    <a href="{{ route('encuestas.preguntas.index', $encuesta) }}" class="btn btn-outline-saedi btn-sm">
                        <i class="bi bi-list-check me-2"></i> Gestionar Preguntas
                    </a>
                    <a href="{{ route('encuestas.respuestas.index', $encuesta) }}" class="btn btn-outline-info btn-sm">
                        <i class="bi bi-people me-2"></i> Ver Respuestas
                    </a>
                    <a href="{{ route('encuestas.reporte', $encuesta) }}" class="btn btn-outline-success btn-sm">
                        <i class="bi bi-bar-chart me-2"></i> Ver Reporte
                    </a>
                    <a href="{{ route('encuestas.export.csv', $encuesta) }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-download me-2"></i> Exportar CSV
                    </a>
                    <a href="{{ route('encuestas.export.excel', $encuesta) }}" class="btn btn-outline-success btn-sm">
                        <i class="bi bi-file-earmark-excel me-2"></i> Exportar Excel
                    </a>
                    <a href="{{ route('jump.index') }}" class="btn btn-outline-dark btn-sm">
                        <i class="bi bi-qr-code me-2"></i> Panel Jump (QR)
                    </a>
                    <hr class="my-1">
                    <form action="{{ route('encuestas.destroy', $encuesta) }}" method="POST"
                          onsubmit="return confirm('¿Eliminar esta encuesta y todos sus datos?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                            <i class="bi bi-trash me-2"></i> Eliminar Encuesta
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function copiarEnlace() {
            const input = document.getElementById('enlace-publico');
            input.select();
            navigator.clipboard.writeText(input.value);
            alert('¡Enlace copiado al portapapeles!');
        }
    </script>
    @endpush
</x-app-layout>
