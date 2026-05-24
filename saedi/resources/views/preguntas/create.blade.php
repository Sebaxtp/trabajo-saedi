{{-- 
    Crear Pregunta - SAEDI
    Formulario para agregar una nueva pregunta a una encuesta.
    Incluye selector de tipo con campos dinámicos para opciones.
--}}

<x-app-layout>
    <x-slot name="header">Agregar Pregunta</x-slot>
    <x-slot name="title">Nueva Pregunta</x-slot>
    <x-slot name="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('encuestas.show', $encuesta) }}">{{ Str::limit($encuesta->titulo, 20) }}</a></li>
        <li class="breadcrumb-item"><a href="{{ route('encuestas.preguntas.index', $encuesta) }}">Preguntas</a></li>
        <li class="breadcrumb-item active">Crear</li>
    </x-slot>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="saedi-card">
                <div class="card-header">
                    <i class="bi bi-plus-circle me-2"></i> Nueva Pregunta para: {{ $encuesta->titulo }}
                </div>
                <div class="card-body">
                    <form action="{{ route('encuestas.preguntas.store', $encuesta) }}" method="POST" id="form-pregunta">
                        @csrf

                        <!-- Enunciado -->
                        <div class="mb-3">
                            <label for="enunciado" class="form-label fw-semibold">Enunciado de la Pregunta <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('enunciado') is-invalid @enderror" 
                                      id="enunciado" name="enunciado" rows="2" required
                                      placeholder="Ej: ¿Cómo calificarías la calidad del servicio?">{{ old('enunciado') }}</textarea>
                            @error('enunciado')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3">
                            <!-- Tipo -->
                            <div class="col-md-6">
                                <label for="tipo" class="form-label fw-semibold">Tipo de Pregunta <span class="text-danger">*</span></label>
                                <select class="form-select @error('tipo') is-invalid @enderror" id="tipo" name="tipo" required onchange="toggleOpciones()">
                                    <option value="">-- Seleccionar --</option>
                                    @foreach($tipos as $key => $label)
                                        <option value="{{ $key }}" {{ old('tipo') === $key ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('tipo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Orden -->
                            <div class="col-md-6">
                                <label for="orden" class="form-label fw-semibold">Orden</label>
                                <input type="number" class="form-control @error('orden') is-invalid @enderror" 
                                       id="orden" name="orden" value="{{ old('orden') }}" min="0"
                                       placeholder="Auto-asignar si se deja vacío">
                                @error('orden')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Tipo Info -->
                        <div id="info-multiple" class="alert alert-info mt-3" style="display:none;font-size:.85rem;">
                            <i class="bi bi-info-circle me-1"></i> Las preguntas de <strong>opción múltiple</strong> requieren al menos 2 opciones de respuesta.
                        </div>
                        <div id="info-likert" class="alert alert-info mt-3" style="display:none;font-size:.85rem;">
                            <i class="bi bi-info-circle me-1"></i> La <strong>escala Likert</strong> genera automáticamente opciones del 1 (Totalmente en desacuerdo) al 5 (Totalmente de acuerdo).
                        </div>
                        <div id="info-abierta" class="alert alert-info mt-3" style="display:none;font-size:.85rem;">
                            <i class="bi bi-info-circle me-1"></i> Las preguntas <strong>abiertas</strong> permiten al encuestado escribir texto libre.
                        </div>

                        <!-- Opciones (solo para tipo 'multiple') -->
                        <div id="opciones-container" class="mt-3" style="display:none;">
                            <label class="form-label fw-semibold">Opciones de Respuesta <span class="text-danger">*</span></label>
                            @error('opciones')
                                <div class="text-danger mb-2" style="font-size:.85rem;">{{ $message }}</div>
                            @enderror
                            <div id="opciones-list">
                                @if(old('opciones'))
                                    @foreach(old('opciones') as $i => $opcion)
                                        <div class="input-group mb-2 opcion-row">
                                            <span class="input-group-text"><i class="bi bi-circle"></i></span>
                                            <input type="text" class="form-control" name="opciones[]" value="{{ $opcion }}" placeholder="Opción {{ $i + 1 }}" required>
                                            <button type="button" class="btn btn-outline-danger" onclick="removeOpcion(this)"><i class="bi bi-x"></i></button>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="input-group mb-2 opcion-row">
                                        <span class="input-group-text"><i class="bi bi-circle"></i></span>
                                        <input type="text" class="form-control" name="opciones[]" placeholder="Opción 1" required>
                                        <button type="button" class="btn btn-outline-danger" onclick="removeOpcion(this)"><i class="bi bi-x"></i></button>
                                    </div>
                                    <div class="input-group mb-2 opcion-row">
                                        <span class="input-group-text"><i class="bi bi-circle"></i></span>
                                        <input type="text" class="form-control" name="opciones[]" placeholder="Opción 2" required>
                                        <button type="button" class="btn btn-outline-danger" onclick="removeOpcion(this)"><i class="bi bi-x"></i></button>
                                    </div>
                                @endif
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-saedi" onclick="addOpcion()">
                                <i class="bi bi-plus me-1"></i> Agregar Opción
                            </button>
                        </div>

                        <!-- Botones -->
                        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                            <a href="{{ route('encuestas.preguntas.index', $encuesta) }}" class="btn btn-outline-secondary">
                                <i class="bi bi-x-lg me-1"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-saedi">
                                <i class="bi bi-check-lg me-1"></i> Crear Pregunta
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        let opcionCount = document.querySelectorAll('.opcion-row').length;

        function toggleOpciones() {
            const tipo = document.getElementById('tipo').value;
            document.getElementById('opciones-container').style.display = tipo === 'multiple' ? 'block' : 'none';
            document.getElementById('info-multiple').style.display = tipo === 'multiple' ? 'block' : 'none';
            document.getElementById('info-likert').style.display = tipo === 'likert' ? 'block' : 'none';
            document.getElementById('info-abierta').style.display = tipo === 'abierta' ? 'block' : 'none';

            // Toggle required en opciones
            document.querySelectorAll('#opciones-list input').forEach(input => {
                input.required = tipo === 'multiple';
            });
        }

        function addOpcion() {
            opcionCount++;
            const html = `
                <div class="input-group mb-2 opcion-row">
                    <span class="input-group-text"><i class="bi bi-circle"></i></span>
                    <input type="text" class="form-control" name="opciones[]" placeholder="Opción ${opcionCount}" required>
                    <button type="button" class="btn btn-outline-danger" onclick="removeOpcion(this)"><i class="bi bi-x"></i></button>
                </div>`;
            document.getElementById('opciones-list').insertAdjacentHTML('beforeend', html);
        }

        function removeOpcion(btn) {
            const rows = document.querySelectorAll('.opcion-row');
            if (rows.length > 2) {
                btn.closest('.opcion-row').remove();
            } else {
                alert('Se requieren al menos 2 opciones.');
            }
        }

        // Init
        toggleOpciones();
    </script>
    @endpush
</x-app-layout>
