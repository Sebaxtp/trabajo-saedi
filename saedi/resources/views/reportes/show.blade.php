{{--
    Reporte / Dashboard por Encuesta - SAEDI
    CRUD 4: Gráficos de barras, pastel y líneas con Chart.js.
    Incluye exportación CSV y Excel.
--}}

<x-app-layout>
    <x-slot name="header">Reporte: {{ $encuesta->titulo }}</x-slot>
    <x-slot name="title">Reporte</x-slot>
    <x-slot name="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('encuestas.index') }}">Encuestas</a></li>
        <li class="breadcrumb-item"><a href="{{ route('encuestas.show', $encuesta) }}">{{ Str::limit($encuesta->titulo, 25) }}</a></li>
        <li class="breadcrumb-item active">Reporte</li>
    </x-slot>

    <!-- Resumen -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="saedi-card stat-card primary p-3">
                <div class="stat-value">{{ $encuesta->respuestasEncuesta->count() }}</div>
                <div class="stat-label">Total respuestas</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="saedi-card stat-card info p-3">
                <div class="stat-value">{{ $encuesta->preguntas->count() }}</div>
                <div class="stat-label">Preguntas</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="saedi-card stat-card success p-3">
                <div class="stat-value text-capitalize">{{ $encuesta->estado }}</div>
                <div class="stat-label">Estado</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="saedi-card p-3 d-flex flex-column gap-2">
                <a href="{{ route('encuestas.export.csv', $encuesta) }}" class="btn btn-sm btn-outline-secondary w-100">
                    <i class="bi bi-filetype-csv me-1"></i> Exportar CSV
                </a>
                <a href="{{ route('encuestas.export.excel', $encuesta) }}" class="btn btn-sm btn-outline-success w-100">
                    <i class="bi bi-file-earmark-excel me-1"></i> Exportar Excel
                </a>
            </div>
        </div>
    </div>

    <!-- Evolución temporal (líneas) -->
    <div class="saedi-card mb-4">
        <div class="card-header">
            <i class="bi bi-graph-up me-2"></i>Respuestas recibidas por día
        </div>
        <div class="card-body">
            <canvas id="chartLineaEncuesta" height="90"></canvas>
        </div>
    </div>

    <!-- Gráficos por pregunta -->
    @forelse($datosGraficos as $index => $dato)
        <div class="saedi-card mb-4">
            <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
                <span><i class="bi bi-bar-chart me-2"></i>{{ $dato['pregunta'] }}</span>
                @if(($dato['tipo'] ?? '') === 'likert' && isset($dato['promedio']))
                    <span class="badge bg-info">Promedio: {{ $dato['promedio'] }}</span>
                @endif
            </div>
            <div class="card-body">
                @if($dato['tipo'] === 'abierta')
                    <p class="text-muted mb-3"><strong>{{ $dato['total'] ?? 0 }}</strong> respuestas de texto registradas.</p>
                    @if(!empty($dato['respuestas']))
                        <ul class="list-group list-group-flush">
                            @foreach(array_slice($dato['respuestas'], 0, 15) as $texto)
                                <li class="list-group-item px-0" style="font-size:.9rem;">{{ $texto }}</li>
                            @endforeach
                        </ul>
                        @if(count($dato['respuestas']) > 15)
                            <p class="text-muted mt-2 mb-0" style="font-size:.8rem;">Mostrando 15 de {{ count($dato['respuestas']) }} respuestas.</p>
                        @endif
                    @else
                        <div class="empty-state py-4">
                            <p class="mb-0">Sin respuestas aún.</p>
                        </div>
                    @endif
                @else
                    <div class="row g-4">
                        <div class="col-lg-7">
                            <canvas id="chartBarra{{ $index }}" height="120"></canvas>
                        </div>
                        <div class="col-lg-5">
                            <canvas id="chartPastel{{ $index }}" height="200"></canvas>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @empty
        <div class="saedi-card">
            <div class="card-body empty-state">
                <i class="bi bi-bar-chart"></i>
                <h5>Sin datos para graficar</h5>
                <p class="text-muted">Agrega preguntas y recibe respuestas para ver el reporte.</p>
                <a href="{{ route('encuestas.preguntas.create', $encuesta) }}" class="btn btn-saedi btn-sm">Agregar preguntas</a>
            </div>
        </div>
    @endforelse

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const lineaLabels = {!! json_encode($respuestasPorDia->pluck('fecha')) !!};
            const lineaData = {!! json_encode($respuestasPorDia->pluck('total')) !!};

            if (document.getElementById('chartLineaEncuesta')) {
                new Chart(document.getElementById('chartLineaEncuesta'), {
                    type: 'line',
                    data: {
                        labels: lineaLabels,
                        datasets: [{
                            label: 'Respuestas',
                            data: lineaData,
                            borderColor: '#0ea5e9',
                            backgroundColor: 'rgba(14,165,233,.12)',
                            fill: true,
                            tension: .35
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: { legend: { display: false } },
                        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
                    }
                });
            }

            const graficos = {!! json_encode($datosGraficos) !!};
            const colores = ['#6366f1', '#0ea5e9', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6'];

            graficos.forEach(function(dato, index) {
                if (dato.tipo === 'abierta') return;

                const barCtx = document.getElementById('chartBarra' + index);
                const pieCtx = document.getElementById('chartPastel' + index);
                if (!barCtx || !pieCtx) return;

                new Chart(barCtx, {
                    type: 'bar',
                    data: {
                        labels: dato.etiquetas,
                        datasets: [{
                            label: 'Frecuencia',
                            data: dato.valores,
                            backgroundColor: colores.slice(0, dato.valores.length),
                            borderRadius: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: { legend: { display: false } },
                        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
                    }
                });

                new Chart(pieCtx, {
                    type: 'pie',
                    data: {
                        labels: dato.etiquetas,
                        datasets: [{
                            data: dato.valores,
                            backgroundColor: colores.slice(0, dato.valores.length),
                            borderWidth: 0
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: { legend: { position: 'bottom', labels: { font: { size: 11 } } } }
                    }
                });
            });
        });
    </script>
    @endpush
</x-app-layout>
