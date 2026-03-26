<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Ovos de Páscoa') — HS Sistemas</title>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --primary: #7c3aed;
            --primary-dark: #6d28d9;
            --primary-light: #a78bfa;
            --sidebar-width: 240px;
        }

        * { font-family: 'Inter', sans-serif; }

        body { background: #f3f0ff; min-height: 100vh; }

        /* ── Sidebar ────────────────────────────── */
        .sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: linear-gradient(180deg, var(--primary) 0%, var(--primary-dark) 100%);
            position: fixed;
            top: 0; left: 0;
            z-index: 1040;
            display: flex;
            flex-direction: column;
            transition: transform .25s ease;
        }
        .sidebar .brand {
            padding: 1.5rem 1rem 1rem;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,.15);
        }
        .sidebar .brand h4 {
            color: #fff; font-weight: 800; margin: 0;
            font-size: 1.15rem; letter-spacing: -.5px;
        }
        .sidebar .brand small { color: rgba(255,255,255,.6); font-size: .72rem; }

        .sidebar .nav-link {
            color: rgba(255,255,255,.75);
            padding: .65rem 1.25rem;
            font-size: .88rem;
            font-weight: 500;
            border-radius: 8px;
            margin: 2px 10px;
            transition: all .15s;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: #fff;
            background: rgba(255,255,255,.15);
        }
        .sidebar .nav-link i { width: 24px; text-align: center; margin-right: 8px; }

        .sidebar-footer {
            margin-top: auto;
            padding: 1rem;
            border-top: 1px solid rgba(255,255,255,.15);
        }
        .sidebar-footer .user-info {
            color: rgba(255,255,255,.8);
            font-size: .8rem;
            margin-bottom: .5rem;
            display: flex;
            align-items: center;
            gap: .5rem;
        }
        .sidebar-footer .user-info i { font-size: 1rem; }
        .sidebar-footer .btn-logout {
            width: 100%;
            background: rgba(255,255,255,.12);
            color: rgba(255,255,255,.85);
            border: none;
            border-radius: 8px;
            padding: .45rem;
            font-size: .82rem;
            font-weight: 500;
            transition: background .15s;
        }
        .sidebar-footer .btn-logout:hover {
            background: rgba(255,255,255,.22);
            color: #fff;
        }

        /* ── Main ───────────────────────────────── */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 2rem;
            min-height: 100vh;
        }

        /* ── Mobile Toggle ──────────────────────── */
        .mobile-topbar {
            display: none;
            position: fixed; top: 0; left: 0; right: 0; z-index: 1050;
            background: var(--primary); color: #fff;
            padding: .65rem 1rem;
        }
        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .main-content { margin-left: 0; padding-top: 4rem; }
            .mobile-topbar { display: flex; align-items: center; justify-content: space-between; }
            .overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.4); z-index: 1035; }
            .overlay.show { display: block; }
        }

        /* ── Cards & Components ─────────────────── */
        .card { border: none; border-radius: 12px; box-shadow: 0 1px 4px rgba(124,58,237,.06); }
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: var(--primary-dark); border-color: var(--primary-dark); }
        .btn-outline-primary { color: var(--primary); border-color: var(--primary); }
        .btn-outline-primary:hover { background: var(--primary); border-color: var(--primary); }
        a { color: var(--primary); }
        a:hover { color: var(--primary-dark); }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-light);
            box-shadow: 0 0 0 .2rem rgba(124,58,237,.15);
        }
        .table th { font-size: .82rem; text-transform: uppercase; letter-spacing: .4px; color: #6b7280; }

        /* ── Stat Cards ─────────────────────────── */
        .stat-card { border-radius: 14px; padding: 1.25rem; color: #fff; position: relative; overflow: hidden; }
        .stat-card .stat-icon { font-size: 2.5rem; opacity: .2; position: absolute; right: 12px; top: 12px; }
        .stat-card .stat-value { font-size: 1.6rem; font-weight: 800; }
        .stat-card .stat-label { font-size: .78rem; opacity: .85; }

        /* ── Wizard / Order Cards ────────────────── */
        .option-card {
            border: 2px solid #e5e7eb; border-radius: 14px; padding: 1rem;
            cursor: pointer; text-align: center; transition: all .15s;
        }
        .option-card:hover { border-color: var(--primary-light); background: #f5f3ff; }
        .option-card.selected { border-color: var(--primary); background: #ede9fe; }
        .option-card .option-icon { font-size: 2rem; margin-bottom: .3rem; }
        .option-card .option-label { font-weight: 700; font-size: .95rem; }
        .option-card .option-desc { font-size: .78rem; color: #6b7280; }

        .sabor-chip {
            display: inline-flex; align-items: center; gap: 6px;
            border: 2px solid #e5e7eb; border-radius: 50px; padding: 6px 14px;
            font-size: .85rem; font-weight: 500; cursor: pointer; transition: all .15s;
        }
        .sabor-chip:hover { border-color: var(--primary-light); background: #f5f3ff; }
        .sabor-chip.selected { border-color: var(--primary); background: #ede9fe; color: var(--primary); }

        .step-section { display: none; }
        .step-section.active { display: block; }

        .cart-item {
            background: #f9fafb; border-radius: 10px; padding: .75rem 1rem;
            margin-bottom: .5rem; display: flex; justify-content: space-between; align-items: center;
        }

        /* ── Badge Status ───────────────────────── */
        .badge-status-pendente { background: #fef3c7; color: #92400e; }
        .badge-status-confirmado { background: #dbeafe; color: #1e40af; }
        .badge-status-pronto { background: #e0e7ff; color: #3730a3; }
        .badge-status-entregue { background: #d1fae5; color: #065f46; }
        .badge-status-cancelado { background: #fee2e2; color: #991b1b; }
    </style>
    @stack('styles')
</head>
<body>

<!-- Mobile Topbar -->
<div class="mobile-topbar">
    <button class="btn btn-sm text-white" id="sidebarToggle"><i class="bi bi-list fs-4"></i></button>
    <span class="fw-bold">🥚 Ovos de Páscoa</span>
    <span></span>
</div>
<div class="overlay" id="overlay"></div>

<!-- Sidebar -->
<nav class="sidebar" id="sidebar">
    <div class="brand">
        <h4>🥚 Ovos de Páscoa</h4>
        <small>Sistema de Gestão</small>
    </div>
    <ul class="nav flex-column mt-3">
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <i class="bi bi-grid-1x2-fill"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('clientes.*') ? 'active' : '' }}" href="{{ route('clientes.index') }}">
                <i class="bi bi-people-fill"></i> Clientes
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('pedidos.*') ? 'active' : '' }}" href="{{ route('pedidos.index') }}">
                <i class="bi bi-bag-fill"></i> Pedidos
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('pagamentos.*') ? 'active' : '' }}" href="{{ route('pagamentos.index') }}">
                <i class="bi bi-cash-stack"></i> Pagamentos
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('entregas.*') ? 'active' : '' }}" href="{{ route('entregas.index') }}">
                <i class="bi bi-truck"></i> Entregas
            </a>
        </li>
    </ul>

    <!-- User & Logout -->
    <div class="sidebar-footer">
        <div class="user-info">
            <i class="bi bi-person-circle"></i>
            <span>{{ Auth::user()->name }}</span>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-logout">
                <i class="bi bi-box-arrow-left me-1"></i> Sair
            </button>
        </form>
    </div>
</nav>

<!-- Main Content -->
<div class="main-content">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-1"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const toggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');
    if (toggle) {
        toggle.addEventListener('click', () => { sidebar.classList.toggle('show'); overlay.classList.toggle('show'); });
        overlay.addEventListener('click', () => { sidebar.classList.remove('show'); overlay.classList.remove('show'); });
    }
</script>
@stack('scripts')
</body>
</html>
