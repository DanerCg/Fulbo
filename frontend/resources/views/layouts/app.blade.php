<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Fulbo') }}@isset($header) — {{ strip_tags($header->toHtml()) }}@endisset</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Logo_fulbo.png') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')

    <style>
        :root {
            --negro:        #0a0a0a;
            --gris-1:       #111111;
            --gris-2:       #181818;
            --gris-3:       #222222;
            --gris-4:       #2e2e2e;
            --gris-5:       #3a3a3a;
            --blanco:       #f0f0eb;
            --blanco-2:     #a0a09a;
            --blanco-3:     #606060;
            --verde:        #1a7a3c;
            --verde-claro:  #23a352;
            --acento:       #d4f53c;
            --sidebar-w:    256px;
        }

        * { box-sizing: border-box; }

        body {
            background: var(--gris-2);
            color: var(--blanco);
            font-family: 'DM Sans', sans-serif;
            margin: 0;
            min-height: 100vh;
        }

        /* ── NAVBAR TOP ──────────────────────────────────────────── */
        .topbar {
            position: fixed;
            top: 0; left: 0; right: 0;
            height: 56px;
            background: var(--negro);
            border-bottom: 1px solid rgba(255,255,255,0.06);
            display: flex;
            align-items: center;
            padding: 0 1.25rem;
            z-index: 1000;
            gap: 1rem;
        }
        .topbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            width: var(--sidebar-w);
            flex-shrink: 0;
        }
        .topbar-brand img { height: 32px; object-fit: contain; }
        .topbar-brand .brand-name {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.3rem;
            color: var(--blanco);
            letter-spacing: 0.05em;
        }
        .topbar-divider {
            width: 1px;
            height: 28px;
            background: rgba(255,255,255,0.08);
            flex-shrink: 0;
        }
        .topbar-page-title {
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--blanco-2);
            flex: 1;
        }
        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .topbar-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: var(--verde);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 600;
            color: #fff;
            cursor: pointer;
            border: 1.5px solid rgba(255,255,255,0.1);
        }
        .topbar-btn {
            background: transparent;
            border: 1px solid rgba(255,255,255,0.1);
            color: var(--blanco-2);
            border-radius: 8px;
            padding: 0.3rem 0.75rem;
            font-size: 0.8rem;
            font-family: 'DM Sans', sans-serif;
            cursor: pointer;
            transition: border-color 0.15s, color 0.15s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .topbar-btn:hover { border-color: rgba(255,255,255,0.3); color: var(--blanco); }
        .topbar-btn.danger:hover { border-color: rgba(220,38,38,0.5); color: #f87171; }

        /* ── SIDEBAR ──────────────────────────────────────────────── */
        .sidebar {
            position: fixed;
            top: 56px;
            left: 0;
            bottom: 0;
            width: var(--sidebar-w);
            background: var(--gris-1);
            border-right: 1px solid rgba(255,255,255,0.05);
            overflow-y: auto;
            overflow-x: hidden;
            z-index: 900;
            padding: 1rem 0.75rem 2rem;
            scrollbar-width: thin;
            scrollbar-color: var(--gris-4) transparent;
        }
        .sidebar::-webkit-scrollbar { width: 4px; }
        .sidebar::-webkit-scrollbar-thumb { background: var(--gris-4); border-radius: 4px; }

        .sidebar-section {
            font-size: 0.67rem;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--blanco-3);
            padding: 0.5rem 0.5rem 0.3rem;
            margin-top: 0.75rem;
        }
        .sidebar-section:first-child { margin-top: 0; }

        .sidebar-divider {
            border: none;
            border-top: 1px solid rgba(255,255,255,0.05);
            margin: 0.6rem 0;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 0.42rem 0.65rem;
            border-radius: 8px;
            color: var(--blanco-2);
            text-decoration: none;
            font-size: 0.855rem;
            font-weight: 400;
            transition: background 0.15s, color 0.15s, transform 0.1s;
            margin-bottom: 1px;
        }
        .sidebar-link i {
            font-size: 1rem;
            width: 18px;
            text-align: center;
            flex-shrink: 0;
        }
        .sidebar-link:hover {
            background: var(--gris-3);
            color: var(--blanco);
            transform: translateX(2px);
        }
        .sidebar-link.active {
            background: var(--verde);
            color: #fff;
            font-weight: 500;
        }
        .sidebar-link.active i { color: #fff; }

        /* Badge "Nuevo" en sidebar */
        .sidebar-badge {
            margin-left: auto;
            background: rgba(212,245,60,0.12);
            color: var(--acento);
            font-size: 0.6rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            padding: 2px 7px;
            border-radius: 100px;
            border: 1px solid rgba(212,245,60,0.2);
        }

        /* ── MAIN CONTENT ─────────────────────────────────────────── */
        .main-wrapper {
            margin-top: 56px;
            margin-left: var(--sidebar-w);
            min-height: calc(100vh - 56px);
            display: flex;
            flex-direction: column;
        }
        .page-header {
            background: var(--gris-1);
            border-bottom: 1px solid rgba(255,255,255,0.05);
            padding: 1rem 1.75rem;
        }
        .page-header h2 {
            font-family: 'DM Sans', sans-serif;
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--blanco);
            margin: 0;
        }
        .page-content {
            flex: 1;
            padding: 1.75rem;
        }

        /* ── CARDS OVERRIDE ───────────────────────────────────────── */
        .card-custom {
            background: var(--gris-1) !important;
            border: 1px solid rgba(255,255,255,0.06) !important;
            color: var(--blanco) !important;
        }
        .card-custom .card-header {
            background: var(--gris-2) !important;
            border-bottom: 1px solid rgba(255,255,255,0.06) !important;
            color: var(--blanco) !important;
        }

        /* ── TABLES OVERRIDE ──────────────────────────────────────── */
        .table {
            color: var(--blanco) !important;
            border-color: rgba(255,255,255,0.06) !important;
        }
        .table thead th {
            background: var(--gris-2) !important;
            color: var(--blanco-2) !important;
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            border-color: rgba(255,255,255,0.06) !important;
        }
        .table tbody tr {
            border-color: rgba(255,255,255,0.04) !important;
        }
        .table tbody tr:hover td {
            background: rgba(255,255,255,0.03) !important;
        }
        .table-dark { background: var(--gris-2) !important; }
        .table-striped > tbody > tr:nth-of-type(odd) > * {
            background: rgba(255,255,255,0.02) !important;
            color: var(--blanco) !important;
        }

        /* ── FORMS OVERRIDE ───────────────────────────────────────── */
        .form-control, .form-select {
            background: var(--gris-3) !important;
            border: 1px solid rgba(255,255,255,0.1) !important;
            color: var(--blanco) !important;
            border-radius: 8px !important;
        }
        .form-control:focus, .form-select:focus {
            background: var(--gris-3) !important;
            border-color: var(--verde-claro) !important;
            box-shadow: 0 0 0 3px rgba(26,122,60,0.2) !important;
            color: var(--blanco) !important;
        }
        .form-control::placeholder { color: var(--blanco-3) !important; }
        .form-label { color: var(--blanco-2) !important; font-size: 0.85rem; font-weight: 500; }
        .input-group-text {
            background: var(--gris-4) !important;
            border-color: rgba(255,255,255,0.1) !important;
            color: var(--blanco-2) !important;
        }

        /* ── BUTTONS OVERRIDE ─────────────────────────────────────── */
        .btn-dark {
            background: var(--gris-4) !important;
            border-color: rgba(255,255,255,0.12) !important;
            color: var(--blanco) !important;
        }
        .btn-dark:hover {
            background: var(--gris-5) !important;
            border-color: rgba(255,255,255,0.2) !important;
            color: var(--blanco) !important;
        }
        .btn-primary { background: var(--verde) !important; border-color: var(--verde) !important; }
        .btn-primary:hover { background: var(--verde-claro) !important; border-color: var(--verde-claro) !important; }
        .btn-success { background: #16a34a !important; border-color: #16a34a !important; }
        .btn-outline-secondary {
            border-color: rgba(255,255,255,0.15) !important;
            color: var(--blanco-2) !important;
        }
        .btn-outline-secondary:hover {
            background: var(--gris-4) !important;
            color: var(--blanco) !important;
        }

        /* ── ALERTS OVERRIDE ──────────────────────────────────────── */
        .alert-success { background: rgba(22,163,74,0.15) !important; border-color: rgba(22,163,74,0.3) !important; color: #86efac !important; }
        .alert-danger  { background: rgba(220,38,38,0.15) !important; border-color: rgba(220,38,38,0.3) !important; color: #fca5a5 !important; }
        .alert-warning { background: rgba(234,179,8,0.15) !important; border-color: rgba(234,179,8,0.3) !important; color: #fde047 !important; }
        .alert-info    { background: rgba(37,99,235,0.15) !important; border-color: rgba(37,99,235,0.3) !important; color: #93c5fd !important; }

        /* ── BADGES OVERRIDE ──────────────────────────────────────── */
        .badge.bg-secondary { background: var(--gris-4) !important; color: var(--blanco-2) !important; }
        .badge.bg-dark      { background: var(--gris-5) !important; color: var(--blanco) !important; }

        /* ── MODAL OVERRIDE ───────────────────────────────────────── */
        .modal-content {
            background: var(--gris-1) !important;
            border: 1px solid rgba(255,255,255,0.08) !important;
            color: var(--blanco) !important;
        }
        .modal-header {
            border-bottom: 1px solid rgba(255,255,255,0.06) !important;
        }
        .modal-footer {
            border-top: 1px solid rgba(255,255,255,0.06) !important;
        }
        .btn-close { filter: invert(1) !important; }

        /* ── DROPDOWN OVERRIDE ────────────────────────────────────── */
        .dropdown-menu {
            background: var(--gris-2) !important;
            border: 1px solid rgba(255,255,255,0.08) !important;
        }
        .dropdown-item { color: var(--blanco-2) !important; }
        .dropdown-item:hover { background: var(--gris-3) !important; color: var(--blanco) !important; }
        .dropdown-divider { border-color: rgba(255,255,255,0.06) !important; }

        /* ── MISC ─────────────────────────────────────────────────── */
        .text-muted { color: var(--blanco-2) !important; }
        .border      { border-color: rgba(255,255,255,0.06) !important; }
        hr           { border-color: rgba(255,255,255,0.06) !important; }
        .bg-light    { background: var(--gris-3) !important; }
        .shadow      { box-shadow: 0 4px 20px rgba(0,0,0,0.4) !important; }

        /* ── RESPONSIVE ───────────────────────────────────────────── */
        @media (max-width: 992px) {
            .sidebar { display: none; }
            .main-wrapper { margin-left: 0; }
        }
    </style>
</head>

<body>

    <!-- ── TOPBAR ──────────────────────────────────────────────────── -->
    <header class="topbar">
        <a href="{{ url('/dashboard') }}" class="topbar-brand">
            <img src="{{ asset('images/Logo_fulbo.png') }}" alt="Fulbo">
            <span class="brand-name">Fulbo</span>
        </a>

        <div class="topbar-divider"></div>

        <span class="topbar-page-title">
            @if (isset($header))
                {{ strip_tags($header->toHtml()) }}
            @else
                Dashboard
            @endif
        </span>

        <div class="topbar-actions ms-auto">
            @auth
                <span class="topbar-btn" style="cursor:default; border:none;">
                    <i class="bi bi-person-fill"></i>
                    {{ Auth::user()->name }}
                </span>

                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="topbar-btn danger">
                        <i class="bi bi-box-arrow-right"></i> Salir
                    </button>
                </form>
            @endauth
        </div>
    </header>

    <!-- ── SIDEBAR ─────────────────────────────────────────────────── -->
    @auth
    <aside class="sidebar">

        {{-- ADMINISTRACIÓN --}}
        <div class="sidebar-section">Administración</div>
        <a class="sidebar-link {{ request()->routeIs('user.*') ? 'active' : '' }}" href="{{ route('user.index') }}">
            <i class="bi bi-people"></i> Usuarios
        </a>
        <a class="sidebar-link {{ request()->routeIs('role.*') ? 'active' : '' }}" href="{{ route('role.index') }}">
            <i class="bi bi-shield-lock"></i> Roles
        </a>

        <hr class="sidebar-divider">

        {{-- ORGANIZACIÓN --}}
        <div class="sidebar-section">Organización</div>
        <a class="sidebar-link {{ request()->routeIs('confederaciones.*') ? 'active' : '' }}" href="{{ route('confederaciones.index') }}">
            <i class="bi bi-globe-americas"></i> Confederaciones
        </a>
        <a class="sidebar-link {{ request()->routeIs('federaciones.*') ? 'active' : '' }}" href="{{ route('federaciones.index') }}">
            <i class="bi bi-flag-fill"></i> Federaciones
        </a>
        <a class="sidebar-link {{ request()->routeIs('divisiones.*') ? 'active' : '' }}" href="{{ route('divisiones.index') }}">
            <i class="bi bi-diagram-3"></i> Divisiones
        </a>
        <a class="sidebar-link {{ request()->routeIs('equipos.*') ? 'active' : '' }}" href="{{ route('equipos.index') }}">
            <i class="bi bi-shield"></i> Equipos
        </a>
        <a class="sidebar-link {{ request()->routeIs('estadios.*') ? 'active' : '' }}" href="{{ route('estadios.index') }}">
            <i class="bi bi-stadium-fill"></i> Estadios
        </a>
        <a class="sidebar-link" href="{{ route('selecciones.confederaciones') }}">
            <i class="bi bi-flag"></i> Selecciones
        </a>

        <hr class="sidebar-divider">

        {{-- JUGADORES --}}
        <div class="sidebar-section">Jugadores & Stats</div>
        <a class="sidebar-link {{ request()->routeIs('jugadores.*') ? 'active' : '' }}" href="{{ route('jugadores.index') }}">
            <i class="bi bi-person-badge"></i> Jugadores
        </a>
        <a class="sidebar-link {{ request()->routeIs('tipos-jugadores.*') ? 'active' : '' }}" href="{{ route('tipos-jugadores.index') }}">
            <i class="bi bi-list-stars"></i> Tipos de Jugadores
        </a>
        <a class="sidebar-link {{ request()->routeIs('estadisticas-jugador.*') ? 'active' : '' }}" href="{{ route('estadisticas-jugador.index') }}">
            <i class="bi bi-bar-chart-line"></i> Estadísticas
        </a>
        <a class="sidebar-link {{ request()->routeIs('tipos-estadisticas.*') ? 'active' : '' }}" href="{{ route('tipos-estadisticas.index') }}">
            <i class="bi bi-clipboard-data"></i> Tipos de Stats
        </a>

        <hr class="sidebar-divider">

        {{-- TÁCTICAS --}}
        <div class="sidebar-section">Tácticas & Estrategia</div>
        <a class="sidebar-link {{ request()->routeIs('alineaciones.*') ? 'active' : '' }}" href="{{ route('alineaciones.index') }}">
            <i class="bi bi-collection-play"></i> Alineaciones
        </a>
        <a class="sidebar-link {{ request()->routeIs('tacticas-predefinidas.*') ? 'active' : '' }}" href="{{ route('tacticas-predefinidas.index') }}">
            <i class="bi bi-diagram-3-fill"></i> Tácticas Predefinidas
        </a>
        <a class="sidebar-link {{ request()->routeIs('estilos-ofensivos.*') ? 'active' : '' }}" href="{{ route('estilos-ofensivos.index') }}">
            <i class="bi bi-lightning-charge-fill"></i> Estilos Ofensivos
        </a>
        <a class="sidebar-link {{ request()->routeIs('estilos-defensivos.*') ? 'active' : '' }}" href="{{ route('estilos-defensivos.index') }}">
            <i class="bi bi-shield-fill-check"></i> Estilos Defensivos
        </a>

        {{-- IA --}}
        <hr class="sidebar-divider">
        <div class="sidebar-section">Inteligencia Artificial</div>
        <a class="sidebar-link {{ request()->routeIs('tacticas.*') ? 'active' : '' }}" href="{{ route('tacticas.index') }}">
            <i class="bi bi-cpu-fill"></i> Recomendaciones IA
        </a>
        <a class="sidebar-link {{ request()->routeIs('tacticas.crear_partido') ? 'active' : '' }}" href="{{ route('tacticas.crear_partido') }}">
            <i class="bi bi-plus-circle"></i> Ingresar Partido
        </a>

        <hr class="sidebar-divider">

        {{-- COMPETICIÓN --}}
        <div class="sidebar-section">Competición</div>
        <a class="sidebar-link {{ request()->routeIs('competiciones.*') ? 'active' : '' }}" href="{{ route('competiciones.index') }}">
            <i class="bi bi-trophy-fill"></i> Competiciones
        </a>
        <a class="sidebar-link {{ request()->routeIs('partidos.*') ? 'active' : '' }}" href="{{ route('partidos.competiciones') }}">
            <i class="bi bi-file-bar-graph"></i> Partidos
        </a>

        <hr class="sidebar-divider">

                {{-- CALIDAD --}}
        <div class="sidebar-section">Calidad</div>
        <a class="sidebar-link {{ request()->routeIs('qa.*') ? 'active' : '' }}" href="{{ route('qa.index') }}">
            <i class="bi bi-bug-fill"></i> QA Automatizado
        </a>


    </aside>
    @endauth

    <!-- ── CONTENIDO PRINCIPAL ─────────────────────────────────────── -->
    <div class="main-wrapper">
        @if (isset($header))
            <div class="page-header">
                {{ $header }}
            </div>
        @endif

        <div class="page-content">
            {{ $slot }}
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')

</body>
</html>