{{-- Detalle de Pregunta - SAEDI --}}
<x-app-layout>
    <x-slot name="header">Pregunta #{{ $pregunta->orden }}</x-slot>
    <x-slot name="title">Pregunta</x-slot>
    <x-slot name="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('encuestas.show', $encuesta) }}">{{ Str::limit($encuesta->titulo, 20) }}</a></li>
        <li class="breadcrumb-item active">Pregunta</li>
    </x-slot>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="saedi-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-question-circle me-2"></i>Detalle de Pregunta</span>
                    @php
                        $tc = ['multiple'=>'primary','likert'=>'info','abierta'=>'success'];
                        $tl = ['multiple'=>'Opción Múltiple','likert'=>'Escala Likert','abierta'=>'Respuesta Abierta'];
                    @endphp
                    <span class="badge bg-{{ $tc[$pregunta->tipo] ?? 'secondary' }}">{{ $tl[$pregunta->tipo] ?? $pregunta->tipo }}</span>
                </div>
                <div class="card-body">
                    <h5 class="fw-bold mb-3">{{ $pregunta->enunciado }}</h5>
                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <small class="text-muted text-uppercase">Orden</small>
                            <div class="fw-semibold">{{ $pregunta->orden }}</div>
                        </div>
                        <div class="col-sm-6">
                            <small class="text-muted text-uppercase">Respuestas recibidas</small>
                            <div class="fw-semibold">{{ $pregunta->respuestasPregunta()->count() }}</div>
                        </div>
                    </div>

                    @if($pregunta->tipo === 'multiple' && $pregunta->opciones)
                        <div class="mb-3">
                            <small class="text-muted text-uppercase">Opciones de Respuesta</small>
                            <ul class="list-group list-group-flush mt-1">
                                @foreach($pregunta->opciones as $opcion)
                                    <li class="list-group-item ps-0"><i class="bi bi-circle me-2 text-primary"></i>{{ $opcion }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @elseif($pregunta->tipo === 'likert')
                        <div class="mb-3">
                            <small class="text-muted text-uppercase">Escala</small>
                            <div class="d-flex gap-2 mt-1">
                                @foreach(\App\Models\Pregunta::escalaLikert() as $val => $label)
                                    <span class="badge bg-light text-dark border px-3 py-2">{{ $val }} - {{ $label }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="d-flex gap-2 pt-3 border-top">
                        <a href="{{ route('encuestas.preguntas.edit', [$encuesta, $pregunta]) }}" class="btn btn-outline-warning btn-sm"><i class="bi bi-pencil me-1"></i>Editar</a>
                        <a href="{{ route('encuestas.preguntas.index', $encuesta) }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Volver</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
