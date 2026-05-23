<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Fulbo — @isset($header){{ strip_tags($header->toHtml()) }}@endisset</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Logo_fulbo.png') }}">

    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    @stack('styles')

    <style>
        :root {
            --negro:       #0a0a0a;
            --gris-1:      #111111;
            --gris-2:      #181818;
            --gris-3:      #222222;
            --gris-4:      #2e2e2e;
            --gris-5:      #3a3a3a;
            --blanco:      #f0f0eb;
            --blanco-2:    #a0a09a;
            --blanco-3:    #606060;
            --azul:        #1e40af;
            --azul-claro:  #2563eb;
            --acento:      #60a5fa;
            --sidebar-w:   256px;
        }

        * { box-sizing: border-box; }

        body {
            background: var(--gris-2);
            color: var(--blanco);
            font-family: 'DM Sans', sans-serif;
            margin: 0;
            min-height: 100vh;
        }

        /* ── TOPBAR ──────────────────────────────────────────── */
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
        .topbar-brand .brand-rol {
            font-size: 0.6rem;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--acento);
            background: rgba(96,165,250,0.1);
            border: 1px solid rgba(96,165,250,0.2);
            padding: 2px 7px;
            border-radius: 100px;
            margin-left: 4px;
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

        /* ── SIDEBAR ────────────────────────────────────────── */
        .sidebar {
            position: fixed;
            top: 56px; left: 0; bottom: 0;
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

        /* Equipo card en sidebar */
        .sidebar-equipo {
            background: rgba(30,64,175,0.12);
            border: 1px solid rgba(30,64,175,0.25);
            border-radius: 10px;
            padding: 0.85rem;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .sidebar-equipo-logo {
            width: 36px; height: 36px;
            border-radius: 50%;
            object-fit: cover;
            border: 1.5px solid rgba(255,255,255,0.1);
            flex-shrink: 0;
        }
        .sidebar-equipo-placeholder {
            width: 36px; height: 36px;
            border-radius: 50%;
            background: rgba(30,64,175,0.3);
            display: flex; align-items: center; justify-content: center;
            font-size: 0.7rem; font-weight: 700; color: var(--acento);
            flex-shrink: 0;
        }
        .sidebar-equipo-nombre {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--blanco);
            line-height: 1.2;
        }
        .sidebar-equipo-rol {
            font-size: 0.65rem;
            color: var(--acento);
        }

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
            background: var(--azul);
            color: #fff;
            font-weight: 500;
        }

        /* Badge IA */
        .sidebar-badge {
            margin-left: auto;
            background: rgba(96,165,250,0.12);
            color: var(--acento);
            font-size: 0.6rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            padding: 2px 7px;
            border-radius: 100px;
            border: 1px solid rgba(96,165,250,0.2);
        }

        /* ── MAIN ───────────────────────────────────────────── */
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
        .page-content { flex: 1; padding: 1.75rem; }

        /* ── CARDS ──────────────────────────────────────────── */
        .card-custom {
            background: var(--gris-1) !important;
            border: 1px solid rgba(255,255,255,0.06) !important;
            color: var(--blanco) !important;
        }

        /* ── TABLES ─────────────────────────────────────────── */
        .table { color: var(--blanco) !important; border-color: rgba(255,255,255,0.06) !important; }
        .table thead th {
            background: var(--gris-2) !important;
            color: var(--blanco-2) !important;
            font-size: 0.78rem; font-weight: 600;
            letter-spacing: 0.05em; text-transform: uppercase;
            border-color: rgba(255,255,255,0.06) !important;
        }
        .table tbody tr { border-color: rgba(255,255,255,0.04) !important; }
        .table tbody tr:hover td { background: rgba(255,255,255,0.03) !important; }

        /* ── FORMS ──────────────────────────────────────────── */
        .form-control, .form-select {
            background: var(--gris-3) !important;
            border: 1px solid rgba(255,255,255,0.1) !important;
            color: var(--blanco) !important;
            border-radius: 8px !important;
        }
        .form-control:focus, .form-select:focus {
            background: var(--gris-3) !important;
            border-color: var(--azul-claro) !important;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.2) !important;
            color: var(--blanco) !important;
        }
        .form-control::placeholder { color: var(--blanco-3) !important; }
        .form-label { color: var(--blanco-2) !important; font-size: 0.85rem; font-weight: 500; }

        /* ── BUTTONS ────────────────────────────────────────── */
        .btn-dark {
            background: var(--gris-4) !important;
            border-color: rgba(255,255,255,0.12) !important;
            color: var(--blanco) !important;
        }
        .btn-primary { background: var(--azul) !important; border-color: var(--azul) !important; }
        .btn-primary:hover { background: var(--azul-claro) !important; border-color: var(--azul-claro) !important; }

        /* ── ALERTS ─────────────────────────────────────────── */
        .alert-success { background: rgba(22,163,74,0.15) !important; border-color: rgba(22,163,74,0.3) !important; color: #86efac !important; }
        .alert-danger  { background: rgba(220,38,38,0.15) !important; border-color: rgba(220,38,38,0.3) !important; color: #fca5a5 !important; }
        .alert-warning { background: rgba(234,179,8,0.15) !important; border-color: rgba(234,179,8,0.3) !important; color: #fde047 !important; }

        /* ── MODAL ──────────────────────────────────────────── */
        .modal-content {
            background: var(--gris-1) !important;
            border: 1px solid rgba(255,255,255,0.08) !important;
            color: var(--blanco) !important;
        }
        .modal-header { border-bottom: 1px solid rgba(255,255,255,0.06) !important; }
        .modal-footer { border-top: 1px solid rgba(255,255,255,0.06) !important; }
        .btn-close { filter: invert(1) !important; }

        /* ── MISC ───────────────────────────────────────────── */
        .text-muted { color: var(--blanco-2) !important; }
        .border { border-color: rgba(255,255,255,0.06) !important; }
        hr { border-color: rgba(255,255,255,0.06) !important; }
        .bg-light { background: var(--gris-3) !important; }

        /* ── RESPONSIVE ─────────────────────────────────────── */
        @media (max-width: 992px) {
            .sidebar { display: none; }
            .main-wrapper { margin-left: 0; }
        }
    </style>
</head>

<body>

    {{-- TOPBAR --}}
    <header class="topbar">
        <a href="{{ route('entrenador.dashboard') }}" class="topbar-brand">
            <img src="{{ asset('images/Logo_fulbo.png') }}" alt="Fulbo">
            <span class="brand-name">Fulbo</span>
            <span class="brand-rol">Entrenador</span>
        </a>

        <div class="topbar-divider"></div>

        <span class="topbar-page-title">
            @isset($header){{ strip_tags($header->toHtml()) }}@endisset
        </span>

        <div class="topbar-actions ms-auto">
            <span class="topbar-btn" style="cursor:default;border:none;">
                <i class="bi bi-person-fill"></i>
                {{ Auth::user()->name }}
            </span>
            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                @csrf
                <button type="submit" class="topbar-btn danger">
                    <i class="bi bi-box-arrow-right"></i> Salir
                </button>
            </form>
        </div>
    </header>

    {{-- SIDEBAR --}}
    <aside class="sidebar">

        {{-- Equipo del entrenador --}}
        @php $equipoAuth = Auth::user()->equipo; @endphp
        @if($equipoAuth)
        <div class="sidebar-equipo">
            @if($equipoAuth->logo)
                <img src="{{ asset('storage/'.$equipoAuth->logo) }}" class="sidebar-equipo-logo" alt="{{ $equipoAuth->nombre }}">
            @else
                <div class="sidebar-equipo-placeholder">{{ substr($equipoAuth->nombre, 0, 2) }}</div>
            @endif
            <div>
                <div class="sidebar-equipo-nombre">{{ $equipoAuth->nombre }}</div>
                <div class="sidebar-equipo-rol">Mi equipo</div>
            </div>
        </div>
        @endif

        {{-- PRINCIPAL --}}
        <div class="sidebar-section">Principal</div>
        <a class="sidebar-link {{ request()->routeIs('entrenador.dashboard') ? 'active' : '' }}"
           href="{{ route('entrenador.dashboard') }}">
            <i class="bi bi-grid-fill"></i> Dashboard
        </a>

        <hr class="sidebar-divider">

        {{-- MI EQUIPO --}}
        <div class="sidebar-section">Mi Equipo</div>
        <a class="sidebar-link {{ request()->routeIs('entrenador.plantilla.*') ? 'active' : '' }}"
           href="{{ route('entrenador.plantilla.index') }}">
            <i class="bi bi-people-fill"></i> Mi Plantilla
        </a>
        <a class="sidebar-link {{ request()->routeIs('entrenador.tacticas.*') ? 'active' : '' }}"
           href="{{ route('entrenador.tacticas.index') }}">
            <i class="bi bi-diagram-3-fill"></i> Mis Tácticas
        </a>
        <a class="sidebar-link {{ request()->routeIs('entrenador.partidos.*') ? 'active' : '' }}"
           href="{{ route('entrenador.partidos.index') }}">
            <i class="bi bi-calendar-event-fill"></i> Mis Partidos
        </a>
        <a class="sidebar-link {{ request()->routeIs('entrenador.pizarron.*') ? 'active' : '' }}"
            href="{{ route('entrenador.pizarron.index') }}">
            <i class="bi bi-easel2-fill"></i> Pizarrón Táctico
        </a>

        <hr class="sidebar-divider">

        {{-- IA --}}
        <div class="sidebar-section">Inteligencia Artificial</div>
        <a class="sidebar-link {{ request()->routeIs('entrenador.ia.*') ? 'active' : '' }}"
           href="{{ route('entrenador.ia.index') }}">
            <i class="bi bi-cpu-fill"></i> Recomendaciones IA
        </a>

    </aside>

    {{-- CONTENIDO --}}
    <div class="main-wrapper">
        @isset($header)
        <div class="page-header">
            {{ $header }}
        </div>
        @endisset

        <div class="page-content">
            {{ $slot }}
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')

</body>
</html>