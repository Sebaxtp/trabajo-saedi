{{-- Mensaje: encuesta no disponible --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>No Disponible - SAEDI</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        *{font-family:'Inter',sans-serif}
        body{background:linear-gradient(135deg,#f1f5f9,#e2e8f0);min-height:100vh;display:flex;align-items:center;justify-content:center}
        .info-card{background:#fff;border-radius:16px;box-shadow:0 10px 40px rgba(0,0,0,.1);text-align:center;padding:3rem 2rem;max-width:500px;width:100%}
        .lock-icon{width:80px;height:80px;background:linear-gradient(135deg,#ef4444,#dc2626);border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-size:2.5rem;color:#fff;margin-bottom:1.5rem}
    </style>
</head>
<body>
    <div class="info-card">
        <div class="lock-icon"><i class="bi bi-lock"></i></div>
        <h2 style="font-weight:700;color:#1e293b;">Encuesta no disponible</h2>
        <p class="text-muted mt-2">La encuesta <strong>"{{ $encuesta->titulo }}"</strong> no está disponible en este momento.</p>
        <p class="text-muted" style="font-size:.85rem;">
            @if($encuesta->estado === 'borrador')
                Esta encuesta aún está en borrador.
            @elseif($encuesta->estado === 'cerrada')
                Esta encuesta ya fue cerrada.
            @else
                La encuesta está fuera de su periodo de actividad.
            @endif
        </p>
        <a href="{{ route('home') }}" class="btn mt-2" style="background:linear-gradient(135deg,#6366f1,#0ea5e9);color:#fff;border-radius:8px;font-weight:600;padding:.5rem 1.5rem;">
            <i class="bi bi-house me-1"></i> Ir al Inicio
        </a>
    </div>
</body>
</html>
