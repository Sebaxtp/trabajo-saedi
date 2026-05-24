{{-- 
    Dashboard Principal - SAEDI
    Muestra estadísticas generales del sistema:
    - Contadores (encuestas totales, activas, respuestas)
    - Gráfico de respuestas por día (últimos 30 días)
    - Distribución de encuestas por estado
    - Últimas encuestas creadas
--}}

<x-app-layout>
    <x-slot name="header">Dashboard</x-slot>
    <x-slot name="title">Dashboard</x-slot>

    <!-- ═══ Stat Cards ═══ -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="saedi-card stat-card primary p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon"><i class="bi bi-clipboard2-data"></i></div>
                    <div>
                        <div class="stat-value">{{ $totalEncuestas }}</div>
                        <div class="stat-label">Total Encuestas</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="saedi-card stat-card success p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon"><i class="bi bi-broadcast"></i></div>
                    <div>
                        <div class="stat-value">{{ $encuestasActivas }}</div>
                        <div class="stat-label">Encuestas Activas</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="saedi-card stat-card info p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
                    <div>
                        <div class="stat-value">{{ $totalRespuestas }}</div>
                        <div class="stat-label">Total Respuestas</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ═══ Charts Row ═══ -->
    <div class="row g-3 mb-4">
        <div class="col-lg-8">
            <div class="saedi-card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <span><i class="bi bi-graph-up me-2"></i>Respuestas - Últimos 30 días</span>
                </div>
                <div class="card-body">
                    <canvas id="chartRespuestasDia" height="100"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="saedi-card">
                <div class="card-header">
                    <i class="bi bi-pie-chart me-2"></i>Estado de Encuestas
                </div>
                <div class="card-body d-flex align-items-center justify-content-center">
                    <canvas id="chartEstado" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- ═══ Latest Surveys ═══ -->
    <div class="saedi-card">
        <div class="card-header d-flex align-items-center justify-content-between">
            <span><i class="bi bi-clock-history me-2"></i>Últimas Encuestas</span>
            <a href="{{ route('encuestas.index') }}" class="btn btn-sm btn-outline-saedi">Ver todas</a>
        </div>
        <div class="card-body p-0">
            @if($ultimasEncuestas->isEmpty())
                <div class="empty-state">
                    <i class="bi bi-clipboard2"></i>
                    <p>No hay encuestas creadas aún.</p>
                    <a href="{{ route('encuestas.create') }}" class="btn btn-saedi btn-sm mt-2">
                        <i class="bi bi-plus-lg me-1"></i> Crear Primera Encuesta
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table saedi-table mb-0">
                        <thead>
                            <tr>
                                <th>Título</th>
                                <th>Estado</th>
                                <th>Respuestas</th>
                                <th>Cierre</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($ultimasEncuestas as $encuesta)
                                <tr>
                                    <td class="fw-semibold">{{ $encuesta->titulo }}</td>
                                    <td>
                                        <span class="badge badge-{{ $encuesta->estado }} rounded-pill px-3">
                                            {{ ucfirst($encuesta->estado) }}
                                        </span>
                                    </td>
                                    <td>{{ $encuesta->respuestas_encuesta_count }}</td>
                                    <td class="text-muted" style="font-size:.85rem;">{{ $encuesta->fecha_cierre->format('d/m/Y') }}</td>
                                    <td>
                                        <a href="{{ route('encuestas.show', $encuesta) }}" class="btn btn-sm btn-outline-saedi">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // ── Gráfico: Respuestas por Día (Línea) ──
            const ctxDia = document.getElementById('chartRespuestasDia').getContext('2d');
            new Chart(ctxDia, {
                type: 'line',
                data: {
                    labels: {!! json_encode($respuestasPorDia->pluck('fecha')) !!},
                    datasets: [{
                        label: 'Respuestas',
                        data: {!! json_encode($respuestasPorDia->pluck('total')) !!},
                        borderColor: '#6366f1',
                        backgroundColor: 'rgba(99,102,241,.1)',
                        fill: true,
                        tension: .4,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, ticks: { stepSize: 1 } }
                    }
                }
            });

            // ── Gráfico: Distribución por Estado (Dona) ──
            const ctxEstado = document.getElementById('chartEstado').getContext('2d');
            const coloresEstado = { borrador: '#f59e0b', activa: '#10b981', cerrada: '#ef4444' };
            new Chart(ctxEstado, {
                type: 'doughnut',
                data: {
                    labels: {!! json_encode($distribucionEstado->pluck('estado')->map(fn($e) => ucfirst($e))) !!},
                    datasets: [{
                        data: {!! json_encode($distribucionEstado->pluck('total')) !!},
                        backgroundColor: {!! json_encode($distribucionEstado->pluck('estado')->map(fn($e) => $coloresEstado[$e] ?? '#94a3b8')->values()) !!},
                        borderWidth: 0,
                    }]
                },
                options: {
                    responsive: true,
                    cutout: '65%',
                    plugins: {
                        legend: { position: 'bottom', labels: { padding: 15, font: { size: 12 } } }
                    }
                }
            });
        });
    </script>
    @endpush
</x-app-layout>
