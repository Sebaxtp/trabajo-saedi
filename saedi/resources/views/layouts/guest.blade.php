<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="SAEDI - Sistema de Análisis de Encuestas y Dashboards Interactivos">

    <title>SAEDI - {{ $title ?? 'Bienvenido' }}</title>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        * { font-family: 'Inter', sans-serif; }

        body {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .guest-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,.3);
            width: 100%;
            max-width: 440px;
            padding: 2.5rem;
        }

        .guest-brand {
            text-align: center;
            margin-bottom: 2rem;
        }

        .guest-brand .icon {
            width: 56px;
            height: 56px;
            background: linear-gradient(135deg, #6366f1 0%, #0ea5e9 100%);
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: #fff;
            margin-bottom: .75rem;
        }

        .guest-brand h1 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
        }

        .guest-brand p {
            font-size: .8rem;
            color: #94a3b8;
            margin: .25rem 0 0;
        }

        .form-control:focus {
            border-color: #818cf8;
            box-shadow: 0 0 0 .2rem rgba(99,102,241,.15);
        }

        .btn-saedi-guest {
            background: linear-gradient(135deg, #6366f1 0%, #0ea5e9 100%);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            padding: .625rem 1.5rem;
            width: 100%;
            transition: all .2s ease;
        }

        .btn-saedi-guest:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(99,102,241,.35);
            color: #fff;
        }

        a { color: #6366f1; }
        a:hover { color: #4f46e5; }
    </style>
</head>
<body>
    <div class="guest-card">
        <div class="guest-brand">
            <div class="icon"><i class="bi bi-bar-chart-line-fill"></i></div>
            <h1>SAEDI</h1>
            <p>Sistema de Análisis de Encuestas</p>
        </div>

        {{ $slot }}
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
