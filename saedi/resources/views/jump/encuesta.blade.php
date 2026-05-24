{{--
    QR pantalla completa para una encuesta (ideal para proyectar o imprimir).
--}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>QR — {{ $encuesta->titulo }} | SAEDI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { min-height: 100vh; background: linear-gradient(135deg, #6366f1, #0ea5e9); display: flex; align-items: center; justify-content: center; font-family: Inter, system-ui, sans-serif; }
        .qr-panel { background: #fff; border-radius: 20px; padding: 2.5rem; max-width: 420px; text-align: center; box-shadow: 0 20px 50px rgba(0,0,0,.2); }
    </style>
</head>
<body>
    <div class="qr-panel">
        <div class="text-primary mb-2"><i class="bi bi-qr-code" style="font-size:2rem;"></i></div>
        <h1 class="h5 fw-bold mb-1">{{ $encuesta->titulo }}</h1>
        <p class="text-muted small mb-4">Escanee con Jump para responder la encuesta</p>
        <div id="qr-encuesta-full" class="d-flex justify-content-center mb-3"></div>
        <p class="small text-break text-muted mb-3">{{ $urlResponder }}</p>
        <a href="{{ route('respuestas.crear', $encuesta) }}" class="btn btn-primary btn-sm">Abrir enlace</a>
        @auth
            <a href="{{ route('encuestas.show', $encuesta) }}" class="btn btn-outline-secondary btn-sm ms-1">Volver</a>
        @endauth
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script>
        new QRCode(document.getElementById('qr-encuesta-full'), {
            text: @json($urlResponder),
            width: 220,
            height: 220,
            correctLevel: QRCode.CorrectLevel.M
        });
    </script>
</body>
</html>
