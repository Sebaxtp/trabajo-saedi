{{-- 
    Editar Encuesta - SAEDI
    Formulario para editar una encuesta existente.
--}}

<x-app-layout>
    <x-slot name="header">Editar Encuesta</x-slot>
    <x-slot name="title">Editar Encuesta</x-slot>
    <x-slot name="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('encuestas.index') }}">Encuestas</a></li>
        <li class="breadcrumb-item active">Editar: {{ $encuesta->titulo }}</li>
    </x-slot>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="saedi-card">
                <div class="card-header">
                    <i class="bi bi-pencil-square me-2"></i> Editar Encuesta
                </div>
                <div class="card-body">
                    <form action="{{ route('encuestas.update', $encuesta) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Título -->
                        <div class="mb-3">
                            <label for="titulo" class="form-label fw-semibold">Título de la Encuesta <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('titulo') is-invalid @enderror" 
                                   id="titulo" name="titulo" value="{{ old('titulo', $encuesta->titulo) }}" required>
                            @error('titulo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Descripción -->
                        <div class="mb-3">
                            <label for="descripcion" class="form-label fw-semibold">Descripción</label>
                            <textarea class="form-control @error('descripcion') is-invalid @enderror" 
                                      id="descripcion" name="descripcion" rows="3">{{ old('descripcion', $encuesta->descripcion) }}</textarea>
                            @error('descripcion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3">
                            <!-- Fecha Apertura -->
                            <div class="col-md-4">
                                <label for="fecha_apertura" class="form-label fw-semibold">Fecha Apertura <span class="text-danger">*</span></label>
                                <input type="datetime-local" class="form-control @error('fecha_apertura') is-invalid @enderror" 
                                       id="fecha_apertura" name="fecha_apertura" 
                                       value="{{ old('fecha_apertura', $encuesta->fecha_apertura->format('Y-m-d\TH:i')) }}" required>
                                @error('fecha_apertura')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Fecha Cierre -->
                            <div class="col-md-4">
                                <label for="fecha_cierre" class="form-label fw-semibold">Fecha Cierre <span class="text-danger">*</span></label>
                                <input type="datetime-local" class="form-control @error('fecha_cierre') is-invalid @enderror" 
                                       id="fecha_cierre" name="fecha_cierre" 
                                       value="{{ old('fecha_cierre', $encuesta->fecha_cierre->format('Y-m-d\TH:i')) }}" required>
                                @error('fecha_cierre')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Estado -->
                            <div class="col-md-4">
                                <label for="estado" class="form-label fw-semibold">Estado <span class="text-danger">*</span></label>
                                <select class="form-select @error('estado') is-invalid @enderror" id="estado" name="estado" required>
                                    <option value="borrador" {{ old('estado', $encuesta->estado) === 'borrador' ? 'selected' : '' }}>Borrador</option>
                                    <option value="activa" {{ old('estado', $encuesta->estado) === 'activa' ? 'selected' : '' }}>Activa</option>
                                    <option value="cerrada" {{ old('estado', $encuesta->estado) === 'cerrada' ? 'selected' : '' }}>Cerrada</option>
                                </select>
                                @error('estado')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Botones -->
                        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                            <a href="{{ route('encuestas.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-x-lg me-1"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-saedi">
                                <i class="bi bi-check-lg me-1"></i> Guardar Cambios
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
