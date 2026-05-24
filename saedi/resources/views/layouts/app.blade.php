@props(['header' => 'Dashboard', 'title' => 'Dashboard'])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="SAEDI - Sistema de Análisis de Encuestas y Dashboards Interactivos">

    <title>SAEDI - {{ $title ?? 'Dashboard' }}</title>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

    <!-- Estilos personalizados SAEDI -->
    <style>
        :root {
            --saedi-primary: #6366f1;
            --saedi-primary-dark: #4f46e5;
            --saedi-primary-light: #818cf8;
            --saedi-secondary: #0ea5e9;
            --saedi-accent: #f59e0b;
            --saedi-success: #10b981;
            --saedi-danger: #ef4444;
            --saedi-warning: #f59e0b;
            --saedi-dark: #0f172a;
            --saedi-sidebar: #1e293b;
            --saedi-body-bg: #f1f5f9;
            --saedi-card-bg: #ffffff;
            --saedi-border: #e2e8f0;
            --saedi-text: #334155;
            --saedi-text-muted: #94a3b8;
            --saedi-gradient: linear-gradient(135deg, #6366f1 0%, #0ea5e9 100%);
            --saedi-shadow: 0 1px 3px rgba(0,0,0,.08), 0 1px 2px rgba(0,0,0,.06);
            --saedi-shadow-lg: 0 10px 15px -3px rgba(0,0,0,.1), 0 4px 6px -2px rgba(0,0,0,.05);
            --saedi-radius: 12px;
            --saedi-transition: all .2s ease;
        }

        * { font-family: 'Inter', sans-serif; }

        body {
            background-color: var(--saedi-body-bg);
            color: var(--saedi-text);
            overflow-x: hidden;
        }

        /* ── Sidebar ──────────────────────────────────────────── */
        .saedi-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 260px;
            height: 100vh;
            background: var(--saedi-sidebar);
            color: #e2e8f0;
            z-index: 1040;
            transition: transform .3s ease;
            display: flex;
            flex-direction: column;
        }

        .saedi-sidebar .brand {
            padding: 1.5rem 1.25rem;
            display: flex;
            align-items: center;
            gap: .75rem;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }

        .saedi-sidebar .brand-icon {
            width: 40px;
            height: 40px;
            background: var(--saedi-gradient);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            color: #fff;
            flex-shrink: 0;
        }

        .saedi-sidebar .brand-text {
            font-weight: 700;
            font-size: 1.2rem;
            letter-spacing: -.025em;
            color: #fff;
        }

        .saedi-sidebar .brand-subtitle {
            font-size: .65rem;
            text-transform: uppercase;
            letter-spacing: .1em;
            color: var(--saedi-text-muted);
        }

        .saedi-sidebar .nav-section {
            padding: 1rem 0;
            flex: 1;
            overflow-y: auto;
        }

        .saedi-sidebar .nav-section-title {
            font-size: .65rem;
            text-transform: uppercase;
            letter-spacing: .1em;
            color: var(--saedi-text-muted);
            padding: .5rem 1.25rem;
            margin-top: .5rem;
        }

        .saedi-sidebar .nav-link {
            display: flex;
            align-items: center;
            gap: .75rem;
            padding: .625rem 1.25rem;
            color: #cbd5e1;
            text-decoration: none;
            font-size: .875rem;
            font-weight: 500;
            transition: var(--saedi-transition);
            border-left: 3px solid transparent;
            margin: 2px 0;
        }

        .saedi-sidebar .nav-link:hover {
            background: rgba(255,255,255,.06);
            color: #fff;
        }

        .saedi-sidebar .nav-link.active {
            background: rgba(99, 102, 241, .15);
            color: var(--saedi-primary-light);
            border-left-color: var(--saedi-primary);
        }

        .saedi-sidebar .nav-link i {
            font-size: 1.125rem;
            width: 20px;
            text-align: center;
        }

        .saedi-sidebar .sidebar-footer {
            padding: 1rem 1.25rem;
            border-top: 1px solid rgba(255,255,255,.08);
        }

        /* ── Main Content ─────────────────────────────────────── */
        .saedi-main {
            margin-left: 260px;
            min-height: 100vh;
            transition: margin-left .3s ease;
        }

        /* ── Top Navbar ───────────────────────────────────────── */
        .saedi-topbar {
            background: var(--saedi-card-bg);
            border-bottom: 1px solid var(--saedi-border);
            padding: .75rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1030;
            box-shadow: var(--saedi-shadow);
        }

        .saedi-topbar .page-title {
            font-size: 1.125rem;
            font-weight: 600;
            margin: 0;
            color: var(--saedi-dark);
        }

        .saedi-topbar .breadcrumb {
            margin: 0;
            font-size: .8rem;
        }

        /* ── Content Area ─────────────────────────────────────── */
        .saedi-content {
            padding: 1.5rem;
        }

        /* ── Cards ────────────────────────────────────────────── */
        .saedi-card {
            background: var(--saedi-card-bg);
            border: 1px solid var(--saedi-border);
            border-radius: var(--saedi-radius);
            box-shadow: var(--saedi-shadow);
            transition: var(--saedi-transition);
        }

        .saedi-card:hover {
            box-shadow: var(--saedi-shadow-lg);
        }

        .saedi-card .card-header {
            background: transparent;
            border-bottom: 1px solid var(--saedi-border);
            padding: 1rem 1.25rem;
            font-weight: 600;
        }

        .saedi-card .card-body {
            padding: 1.25rem;
        }

        /* ── Stat Cards ───────────────────────────────────────── */
        .stat-card {
            position: relative;
            overflow: hidden;
        }

        .stat-card .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }

        .stat-card .stat-value {
            font-size: 1.75rem;
            font-weight: 700;
            line-height: 1;
        }

        .stat-card .stat-label {
            font-size: .8rem;
            color: var(--saedi-text-muted);
            font-weight: 500;
        }

        .stat-card::after {
            content: '';
            position: absolute;
            top: -30px;
            right: -30px;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            opacity: .06;
        }

        .stat-card.primary .stat-icon { background: rgba(99,102,241,.12); color: var(--saedi-primary); }
        .stat-card.primary::after { background: var(--saedi-primary); }
        .stat-card.success .stat-icon { background: rgba(16,185,129,.12); color: var(--saedi-success); }
        .stat-card.success::after { background: var(--saedi-success); }
        .stat-card.info .stat-icon { background: rgba(14,165,233,.12); color: var(--saedi-secondary); }
        .stat-card.info::after { background: var(--saedi-secondary); }
        .stat-card.warning .stat-icon { background: rgba(245,158,11,.12); color: var(--saedi-warning); }
        .stat-card.warning::after { background: var(--saedi-warning); }

        /* ── Badges ───────────────────────────────────────────── */
        .badge-borrador { background: #fef3c7; color: #92400e; }
        .badge-activa   { background: #d1fae5; color: #065f46; }
        .badge-cerrada  { background: #fee2e2; color: #991b1b; }

        /* ── Buttons ──────────────────────────────────────────── */
        .btn-saedi {
            background: var(--saedi-gradient);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            padding: .5rem 1.25rem;
            transition: var(--saedi-transition);
        }

        .btn-saedi:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(99,102,241,.35);
            color: #fff;
        }

        .btn-outline-saedi {
            border: 1.5px solid var(--saedi-primary);
            color: var(--saedi-primary);
            border-radius: 8px;
            font-weight: 600;
            padding: .5rem 1.25rem;
            transition: var(--saedi-transition);
            background: transparent;
        }

        .btn-outline-saedi:hover {
            background: var(--saedi-primary);
            color: #fff;
        }

        /* ── Tables ───────────────────────────────────────────── */
        .saedi-table {
            border-collapse: separate;
            border-spacing: 0;
        }

        .saedi-table thead th {
            background: var(--saedi-body-bg);
            font-size: .75rem;
            text-transform: uppercase;
            letter-spacing: .05em;
            color: var(--saedi-text-muted);
            font-weight: 600;
            border-bottom: 2px solid var(--saedi-border);
            padding: .75rem 1rem;
            white-space: nowrap;
        }

        .saedi-table tbody td {
            padding: .75rem 1rem;
            vertical-align: middle;
            border-bottom: 1px solid var(--saedi-border);
            font-size: .875rem;
        }

        .saedi-table tbody tr:hover {
            background: rgba(99,102,241,.03);
        }

        /* ── Forms ────────────────────────────────────────────── */
        .form-control:focus, .form-select:focus {
            border-color: var(--saedi-primary-light);
            box-shadow: 0 0 0 .2rem rgba(99,102,241,.15);
        }

        /* ── Alert Messages ───────────────────────────────────── */
        .saedi-alert {
            border-radius: var(--saedi-radius);
            border: none;
            padding: 1rem 1.25rem;
            display: flex;
            align-items: center;
            gap: .75rem;
            animation: slideDown .3s ease;
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ── Empty State ──────────────────────────────────────── */
        .empty-state {
            text-align: center;
            padding: 3rem 1rem;
            color: var(--saedi-text-muted);
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: .4;
        }

        /* ── Mobile Responsive ────────────────────────────────── */
        @media (max-width: 991.98px) {
            .saedi-sidebar { transform: translateX(-100%); }
            .saedi-sidebar.show { transform: translateX(0); }
            .saedi-main { margin-left: 0; }
            .sidebar-overlay {
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,.5);
                z-index: 1035;
                display: none;
            }
            .sidebar-overlay.show { display: block; }
        }

        /* ── Likert Visual Scale ──────────────────────────────── */
        .likert-scale {
            display: flex;
            gap: .5rem;
            justify-content: center;
        }

        .likert-option {
            text-align: center;
            cursor: pointer;
        }

        .likert-option input[type="radio"] { display: none; }

        .likert-option label {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: .25rem;
            padding: .5rem .75rem;
            border-radius: 8px;
            border: 2px solid var(--saedi-border);
            cursor: pointer;
            transition: var(--saedi-transition);
            font-size: .75rem;
            min-width: 70px;
        }

        .likert-option input[type="radio"]:checked + label {
            border-color: var(--saedi-primary);
            background: rgba(99,102,241,.08);
            color: var(--saedi-primary);
        }

        .likert-option label .number {
            font-size: 1.25rem;
            font-weight: 700;
        }

        /* ── Animations ───────────────────────────────────────── */
        .fade-in {
            animation: fadeIn .5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ── Scrollbar ────────────────────────────────────────── */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
</head>
<body>
    <!-- Overlay para mobile -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    <!-- ═══ Sidebar ═══ -->
    <aside class="saedi-sidebar" id="sidebar">
        <div class="brand">
            <div class="brand-icon"><i class="bi bi-bar-chart-line-fill"></i></div>
            <div>
                <div class="brand-text">SAEDI</div>
                <div class="brand-subtitle">Encuestas & Dashboards</div>
            </div>
        </div>

        <div class="nav-section">
            <div class="nav-section-title">Principal</div>
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>

            <div class="nav-section-title">Gestión</div>
            <a href="{{ route('encuestas.index') }}" class="nav-link {{ request()->routeIs('encuestas.*') && !request()->routeIs('encuestas.reporte') ? 'active' : '' }}">
                <i class="bi bi-clipboard2-data"></i> Encuestas
            </a>
            <a href="{{ route('jump.index') }}" class="nav-link {{ request()->routeIs('jump.*') ? 'active' : '' }}">
                <i class="bi bi-qr-code"></i> Acceso Jump (QR)
            </a>

            <div class="nav-section-title">Cuenta</div>
            <a href="{{ route('profile.edit') }}" class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <i class="bi bi-person-circle"></i> Mi Perfil
            </a>
        </div>

        <div class="sidebar-footer">
            <div class="d-flex align-items-center gap-2 mb-2">
                <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center text-white" style="width:32px;height:32px;font-size:.75rem;">
                    {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                </div>
                <div>
                    <div style="font-size:.8rem;font-weight:600;color:#fff;">{{ Auth::user()->name }}</div>
                    <div style="font-size:.65rem;color:var(--saedi-text-muted);">{{ Auth::user()->email }}</div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-sm w-100" style="background:rgba(255,255,255,.06);color:#cbd5e1;border:1px solid rgba(255,255,255,.1);">
                    <i class="bi bi-box-arrow-left me-1"></i> Cerrar Sesión
                </button>
            </form>
        </div>
    </aside>

    <!-- ═══ Main Content ═══ -->
    <div class="saedi-main">
        <!-- Top Bar -->
        <div class="saedi-topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-sm d-lg-none" onclick="toggleSidebar()" style="border:none;font-size:1.25rem;">
                    <i class="bi bi-list"></i>
                </button>
                <div>
                    <h1 class="page-title">{{ $header ?? 'Dashboard' }}</h1>
                    @isset($breadcrumb)
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0" style="font-size:.75rem;">
                                {{ $breadcrumb }}
                            </ol>
                        </nav>
                    @endisset
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge rounded-pill" style="background:var(--saedi-gradient);font-size:.7rem;">v1.0</span>
            </div>
        </div>

        <!-- Flash Messages -->
        <div class="saedi-content pb-0">
            @if(session('success'))
                <div class="alert alert-success saedi-alert" role="alert">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>{{ session('success') }}</span>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger saedi-alert" role="alert">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <span>{{ session('error') }}</span>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger saedi-alert" role="alert">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <div>
                        <strong>Por favor corrige los siguientes errores:</strong>
                        <ul class="mb-0 mt-1" style="font-size:.85rem;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif
        </div>

        <!-- Page Content -->
        <div class="saedi-content fade-in">
            {{ $slot }}
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Sidebar Toggle -->
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
            document.getElementById('sidebarOverlay').classList.toggle('show');
        }
    </script>

    <!-- Page-specific scripts -->
    @stack('scripts')
</body>
</html>
