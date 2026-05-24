{{--
    Página de inicio pública - SAEDI
    Sistema de Análisis de Encuestas y Dashboards Interactivos
    UNIPAZ — Desarrollo de Aplicaciones Móviles
--}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="SAEDI - Sistema de Análisis de Encuestas y Dashboards Interactivos">
    <title>SAEDI — Encuestas y Dashboards</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body { background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%); min-height: 100vh; color: #e2e8f0; }
        .hero { padding: 4rem 0 3rem; }
        .brand-icon { width: 56px; height: 56px; background: linear-gradient(135deg, #6366f1, #0ea5e9); border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; color: #fff; }
        .feature-card { background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.1); border-radius: 14px; padding: 1.25rem; height: 100%; }
        .btn-saedi { background: linear-gradient(135deg, #6366f1, #0ea5e9); color: #fff; border: none; font-weight: 600; border-radius: 10px; padding: .6rem 1.5rem; }
        .btn-saedi:hover { color: #fff; transform: translateY(-1px); box-shadow: 0 6px 20px rgba(99,102,241,.4); }
    </style>
</head>
<body>
    <nav class="container py-3 d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-2">
            <div class="brand-icon"><i class="bi bi-bar-chart-line-fill"></i></div>
            <span class="fw-bold fs-5 text-white">SAEDI</span>
        </div>
        <div class="d-flex gap-2">
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-saedi btn-sm">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">Iniciar sesión</a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn btn-saedi btn-sm">Registrarse</a>
                @endif
            @endauth
        </div>
    </nav>

    <section class="hero container text-center">
        <p class="text-uppercase mb-2" style="font-size:.75rem;letter-spacing:.15em;color:#94a3b8;">UNIPAZ · Ing. Informática</p>
        <h1 class="display-5 fw-bold text-white mb-3">Sistema de Análisis de Encuestas<br>y Dashboards Interactivos</h1>
        <p class="lead text-secondary mx-auto mb-4" style="max-width:640px;">
            Diseña encuestas con opción múltiple, escala Likert y respuesta abierta.
            Recolecta respuestas en tiempo real y visualiza resultados con gráficos interactivos.
        </p>
        <div class="d-flex flex-wrap justify-content-center gap-2">
            @auth
                <a href="{{ route('encuestas.index') }}" class="btn btn-saedi"><i class="bi bi-clipboard2-data me-2"></i>Mis encuestas</a>
                <a href="{{ route('jump.index') }}" class="btn btn-outline-light"><i class="bi bi-qr-code me-2"></i>Acceso Jump (QR)</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-saedi"><i class="bi bi-box-arrow-in-right me-2"></i>Acceder al sistema</a>
            @endauth
        </div>
        <p class="mt-4 mb-0 small text-muted">
            Integrantes: Juan Sebastián Rincón Giraldo · Yon Alex Jaraba
        </p>
    </section>

    <section class="container pb-5">
        <div class="row g-3">
            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <i class="bi bi-clipboard2-check text-primary fs-4 mb-2"></i>
                    <h6 class="text-white fw-semibold">CRUD Encuestas</h6>
                    <p class="small text-secondary mb-0">Borrador, activa o cerrada. Filtrado por estado y fechas de apertura/cierre.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <i class="bi bi-list-check text-info fs-4 mb-2"></i>
                    <h6 class="text-white fw-semibold">CRUD Preguntas</h6>
                    <p class="small text-secondary mb-0">Múltiple opción, Likert 1–5 y texto abierto con opciones configurables.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <i class="bi bi-shield-check text-success fs-4 mb-2"></i>
                    <h6 class="text-white fw-semibold">CRUD Respuestas</h6>
                    <p class="small text-secondary mb-0">Control anti-duplicado por IP y sesión. Formulario público anónimo.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <i class="bi bi-bar-chart-line text-warning fs-4 mb-2"></i>
                    <h6 class="text-white fw-semibold">Dashboards</h6>
                    <p class="small text-secondary mb-0">Gráficos de barras, pastel y líneas. Exportación CSV y Excel.</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="container pb-4 text-center">
        <p class="small text-muted mb-0">Laravel {{ app()->version() }} · SQLite · Bootstrap 5</p>
    </footer>
</body>
</html>
