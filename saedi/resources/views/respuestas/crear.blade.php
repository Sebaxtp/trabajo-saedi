{{-- 
    Formulario Público de Respuesta - SAEDI
    CRUD 3: Formulario accesible sin autenticación para responder encuestas.
    Muestra todas las preguntas según su tipo con controles adecuados.
--}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $encuesta->titulo }} - SAEDI</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        *{font-family:'Inter',sans-serif}
        body{background:linear-gradient(135deg,#f1f5f9 0%,#e2e8f0 100%);min-height:100vh}
        .survey-header{background:linear-gradient(135deg,#6366f1 0%,#0ea5e9 100%);color:#fff;padding:2.5rem 2rem;border-radius:16px 16px 0 0}
        .survey-card{background:#fff;border-radius:16px;box-shadow:0 10px 40px rgba(0,0,0,.1);overflow:hidden;max-width:800px;margin:2rem auto}
        .survey-body{padding:2rem}
        .question-card{background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:1.5rem;margin-bottom:1.5rem;transition:all .2s}
        .question-card:hover{border-color:#818cf8;box-shadow:0 2px 8px rgba(99,102,241,.1)}
        .question-number{width:32px;height:32px;background:#6366f1;color:#fff;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;font-weight:700;font-size:.85rem;flex-shrink:0}
        .question-label{font-weight:600;font-size:1rem;color:#1e293b}
        .option-label{display:flex;align-items:center;gap:.75rem;padding:.625rem 1rem;border:2px solid #e2e8f0;border-radius:10px;cursor:pointer;transition:all .2s;margin-bottom:.5rem}
        .option-label:hover{border-color:#818cf8;background:rgba(99,102,241,.03)}
        .option-label input:checked~.option-text{color:#6366f1;font-weight:600}
        .option-label:has(input:checked){border-color:#6366f1;background:rgba(99,102,241,.06)}
        .likert-group{display:flex;gap:.5rem;justify-content:center;flex-wrap:wrap}
        .likert-btn{text-align:center;cursor:pointer}
        .likert-btn input{display:none}
        .likert-btn label{display:flex;flex-direction:column;align-items:center;gap:.25rem;padding:.75rem;border-radius:10px;border:2px solid #e2e8f0;cursor:pointer;transition:all .2s;min-width:80px;font-size:.75rem}
        .likert-btn label .num{font-size:1.5rem;font-weight:700;color:#64748b}
        .likert-btn input:checked+label{border-color:#6366f1;background:rgba(99,102,241,.08)}
        .likert-btn input:checked+label .num{color:#6366f1}
        .btn-submit{background:linear-gradient(135deg,#6366f1 0%,#0ea5e9 100%);color:#fff;border:none;border-radius:10px;font-weight:700;padding:.75rem 2rem;font-size:1rem;transition:all .2s}
        .btn-submit:hover{transform:translateY(-2px);box-shadow:0 8px 20px rgba(99,102,241,.35);color:#fff}
        .brand-link{color:rgba(255,255,255,.8);text-decoration:none;font-size:.8rem}
    </style>
</head>
<body>
    <div class="survey-card">
        <div class="survey-header">
            <div class="d-flex align-items-center gap-2 mb-2">
                <i class="bi bi-bar-chart-line-fill" style="font-size:1.5rem;"></i>
                <span class="brand-link">SAEDI</span>
            </div>
            <h1 style="font-size:1.5rem;font-weight:700;margin:0;">{{ $encuesta->titulo }}</h1>
            @if($encuesta->descripcion)
                <p style="margin:.75rem 0 0;opacity:.85;font-size:.9rem;">{{ $encuesta->descripcion }}</p>
            @endif
        </div>

        <div class="survey-body">
            @if($errors->any())
                <div class="alert alert-danger rounded-3 mb-4">
                    <i class="bi bi-exclamation-triangle me-1"></i>
                    <strong>Por favor corrige los errores:</strong>
                    <ul class="mb-0 mt-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if($encuesta->preguntas->isEmpty())
                <div class="alert alert-warning rounded-3 text-center">
                    <i class="bi bi-exclamation-circle me-1"></i>
                    Esta encuesta aún no tiene preguntas. Contacte al administrador.
                </div>
            @else
            <form action="{{ route('respuestas.guardar', $encuesta) }}" method="POST">
                @csrf

                @foreach($encuesta->preguntas as $index => $pregunta)
                    <div class="question-card">
                        <div class="d-flex align-items-start gap-3 mb-3">
                            <div class="question-number">{{ $index + 1 }}</div>
                            <div class="question-label">{{ $pregunta->enunciado }}</div>
                        </div>

                        @switch($pregunta->tipo)
                            @case('multiple')
                                @foreach($pregunta->opciones ?? [] as $opcion)
                                    <label class="option-label">
                                        <input type="radio" name="respuestas[{{ $pregunta->id }}]" value="{{ $opcion }}" 
                                               {{ old('respuestas.'.$pregunta->id) === $opcion ? 'checked' : '' }}>
                                        <span class="option-text">{{ $opcion }}</span>
                                    </label>
                                @endforeach
                                @break

                            @case('likert')
                                <div class="likert-group">
                                    @foreach(\App\Models\Pregunta::escalaLikert() as $val => $label)
                                        <div class="likert-btn">
                                            <input type="radio" name="respuestas[{{ $pregunta->id }}]" value="{{ $val }}" 
                                                   id="q{{ $pregunta->id }}_{{ $val }}"
                                                   {{ (int)old('respuestas.'.$pregunta->id) === $val ? 'checked' : '' }}>
                                            <label for="q{{ $pregunta->id }}_{{ $val }}">
                                                <span class="num">{{ $val }}</span>
                                                {{ $label }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                                @break

                            @case('abierta')
                                <textarea class="form-control" name="respuestas[{{ $pregunta->id }}]" rows="3" 
                                          placeholder="Escribe tu respuesta aquí..." style="border-radius:10px;">{{ old('respuestas.'.$pregunta->id) }}</textarea>
                                @break
                        @endswitch
                    </div>
                @endforeach

                <div class="text-center mt-4">
                    <button type="submit" class="btn-submit">
                        <i class="bi bi-send me-2"></i> Enviar Respuestas
                    </button>
                    <p class="text-muted mt-3" style="font-size:.8rem;">
                        <i class="bi bi-shield-check me-1"></i> Tus respuestas son confidenciales
                    </p>
                </div>
            </form>
            @endif
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
