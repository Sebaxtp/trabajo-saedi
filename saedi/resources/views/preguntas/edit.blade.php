{{-- Editar Pregunta - SAEDI --}}
<x-app-layout>
    <x-slot name="header">Editar Pregunta</x-slot>
    <x-slot name="title">Editar Pregunta</x-slot>
    <x-slot name="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('encuestas.show', $encuesta) }}">{{ Str::limit($encuesta->titulo, 20) }}</a></li>
        <li class="breadcrumb-item active">Editar Pregunta</li>
    </x-slot>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="saedi-card">
                <div class="card-header"><i class="bi bi-pencil-square me-2"></i>Editar Pregunta</div>
                <div class="card-body">
                    <form action="{{ route('encuestas.preguntas.update', [$encuesta, $pregunta]) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="enunciado" class="form-label fw-semibold">Enunciado <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('enunciado') is-invalid @enderror" id="enunciado" name="enunciado" rows="2" required>{{ old('enunciado', $pregunta->enunciado) }}</textarea>
                            @error('enunciado')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="tipo" class="form-label fw-semibold">Tipo <span class="text-danger">*</span></label>
                                <select class="form-select @error('tipo') is-invalid @enderror" id="tipo" name="tipo" required onchange="toggleOpciones()">
                                    @foreach($tipos as $key => $label)
                                        <option value="{{ $key }}" {{ old('tipo', $pregunta->tipo) === $key ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('tipo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="orden" class="form-label fw-semibold">Orden</label>
                                <input type="number" class="form-control" id="orden" name="orden" value="{{ old('orden', $pregunta->orden) }}" min="0">
                            </div>
                        </div>

                        <div id="opciones-container" class="mt-3" style="display:none;">
                            <label class="form-label fw-semibold">Opciones <span class="text-danger">*</span></label>
                            <div id="opciones-list">
                                @php
                                    $opcionesDefault = $pregunta->tipo === 'multiple' ? ($pregunta->opciones ?? ['', '']) : ['', ''];
                                    if (count($opcionesDefault) < 2) { $opcionesDefault = ['', '']; }
                                    $opciones = old('opciones', $opcionesDefault);
                                @endphp
                                @foreach($opciones as $i => $opcion)
                                <div class="input-group mb-2 opcion-row">
                                    <span class="input-group-text"><i class="bi bi-circle"></i></span>
                                    <input type="text" class="form-control" name="opciones[]" value="{{ $opcion }}" placeholder="Opción {{ $i+1 }}" required>
                                    <button type="button" class="btn btn-outline-danger" onclick="removeOpcion(this)"><i class="bi bi-x"></i></button>
                                </div>
                                @endforeach
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-saedi" onclick="addOpcion()"><i class="bi bi-plus me-1"></i>Agregar Opción</button>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                            <a href="{{ route('encuestas.preguntas.index', $encuesta) }}" class="btn btn-outline-secondary"><i class="bi bi-x-lg me-1"></i>Cancelar</a>
                            <button type="submit" class="btn btn-saedi"><i class="bi bi-check-lg me-1"></i>Guardar</button>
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
            document.querySelectorAll('#opciones-list input').forEach(i => i.required = tipo === 'multiple');
        }
        function addOpcion() {
            opcionCount++;
            document.getElementById('opciones-list').insertAdjacentHTML('beforeend',
                `<div class="input-group mb-2 opcion-row"><span class="input-group-text"><i class="bi bi-circle"></i></span><input type="text" class="form-control" name="opciones[]" placeholder="Opción ${opcionCount}" required><button type="button" class="btn btn-outline-danger" onclick="removeOpcion(this)"><i class="bi bi-x"></i></button></div>`);
        }
        function removeOpcion(btn) {
            if (document.querySelectorAll('.opcion-row').length > 2) btn.closest('.opcion-row').remove();
            else alert('Mínimo 2 opciones.');
        }
        toggleOpciones();
    </script>
    @endpush
</x-app-layout>
