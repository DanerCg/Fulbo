<x-app-layout>
    <x-slot name="header">
        <h2 class="fw-bold text-white">
            <i class="bi bi-grid-fill me-2"></i> Dashboard
        </h2>
    </x-slot>

    <div class="dashboard">

        {{-- ── BIENVENIDA ──────────────────────────────────────────── --}}
        <div class="welcome-banner mb-4">
            <div class="welcome-text">
                <div class="welcome-hora" id="hora-actual"></div>
                <h1 class="welcome-titulo">
                    Hola, <span>{{ Auth::user()->name }}</span> 
                </h1>
                <p class="welcome-sub">
                    Tu sistema de inteligencia táctica está listo. ¿Qué analizamos hoy?
                </p>
            </div>
            <div class="welcome-fecha" id="fecha-actual"></div>
        </div>

        {{-- ── STATS RÁPIDAS ────────────────────────────────────────── --}}
        <div class="stats-grid mb-4">
            <div class="stat-card">
                <div class="stat-icon" style="background:rgba(26,122,60,0.15);color:#23a352;">
                    <i class="bi bi-shield-fill"></i>
                </div>
                <div class="stat-info">
                    <div class="stat-num">{{ \App\Models\Equipo::count() }}</div>
                    <div class="stat-lbl">Equipos registrados</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background:rgba(37,99,235,0.15);color:#60a5fa;">
                    <i class="bi bi-person-badge-fill"></i>
                </div>
                <div class="stat-info">
                    <div class="stat-num">{{ \App\Models\Jugador::count() }}</div>
                    <div class="stat-lbl">Jugadores registrados</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background:rgba(212,245,60,0.12);color:#d4f53c;">
                    <i class="bi bi-diagram-3-fill"></i>
                </div>
                <div class="stat-info">
                    <div class="stat-num">{{ \App\Models\TacticaPredefinida::count() }}</div>
                    <div class="stat-lbl">Tácticas creadas</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background:rgba(220,38,38,0.15);color:#f87171;">
                    <i class="bi bi-trophy-fill"></i>
                </div>
                <div class="stat-info">
                    <div class="stat-num">{{ \App\Models\Competicion::count() }}</div>
                    <div class="stat-lbl">Competiciones</div>
                </div>
            </div>
        </div>

        {{-- ── ACCESOS RÁPIDOS ──────────────────────────────────────── --}}
        <div class="section-label mb-3">Accesos rápidos</div>
        <div class="quick-grid mb-4">

            <a href="{{ route('tacticas.index') }}" class="quick-card ia">
                <div class="quick-icon"><i class="bi bi-cpu-fill"></i></div>
                <div class="quick-info">
                    <div class="quick-titulo">Recomendaciones IA</div>
                    <div class="quick-desc">Analiza al rival y obtén un plan táctico</div>
                </div>
                <span class="quick-badge">NUEVO</span>
                <i class="bi bi-arrow-right quick-arrow"></i>
            </a>

            <a href="{{ route('tacticas-predefinidas.index') }}" class="quick-card">
                <div class="quick-icon"><i class="bi bi-diagram-3-fill"></i></div>
                <div class="quick-info">
                    <div class="quick-titulo">Tácticas Predefinidas</div>
                    <div class="quick-desc">Gestiona tus sistemas de juego</div>
                </div>
                <i class="bi bi-arrow-right quick-arrow"></i>
            </a>

            <a href="{{ route('jugadores.index') }}" class="quick-card">
                <div class="quick-icon"><i class="bi bi-person-badge-fill"></i></div>
                <div class="quick-info">
                    <div class="quick-titulo">Jugadores</div>
                    <div class="quick-desc">Administra tu plantilla completa</div>
                </div>
                <i class="bi bi-arrow-right quick-arrow"></i>
            </a>

            <a href="{{ route('equipos.index') }}" class="quick-card">
                <div class="quick-icon"><i class="bi bi-shield-fill"></i></div>
                <div class="quick-info">
                    <div class="quick-titulo">Equipos</div>
                    <div class="quick-desc">Gestión de clubes y plantillas</div>
                </div>
                <i class="bi bi-arrow-right quick-arrow"></i>
            </a>

            <a href="{{ route('competiciones.index') }}" class="quick-card">
                <div class="quick-icon"><i class="bi bi-trophy-fill"></i></div>
                <div class="quick-info">
                    <div class="quick-titulo">Competiciones</div>
                    <div class="quick-desc">Torneos, ligas y copas</div>
                </div>
                <i class="bi bi-arrow-right quick-arrow"></i>
            </a>

            <a href="{{ route('tacticas.crear_partido') }}" class="quick-card">
                <div class="quick-icon"><i class="bi bi-plus-circle-fill"></i></div>
                <div class="quick-info">
                    <div class="quick-titulo">Ingresar Partido</div>
                    <div class="quick-desc">Registra resultados y estadísticas</div>
                </div>
                <i class="bi bi-arrow-right quick-arrow"></i>
            </a>

        </div>

        {{-- ── INFO SISTEMA IA ──────────────────────────────────────── --}}
        <div class="section-label mb-3">Sistema de IA</div>
        <div class="ia-status-card mb-4">
            <div class="ia-status-left">
                <div class="ia-dot"></div>
                <div>
                    <div class="ia-status-titulo">Motor de análisis táctico activo</div>
                    <div class="ia-status-desc">
                        Conectado a <strong>http://127.0.0.1:8001</strong> · Liga Boliviana 2023-2024
                    </div>
                </div>
            </div>
            <a href="{{ route('tacticas.index') }}" class="ia-status-btn">
                <i class="bi bi-cpu-fill me-1"></i> Ir a Recomendaciones
            </a>
        </div>

        {{-- ── TIPS ─────────────────────────────────────────────────── --}}
        <div class="tips-grid">
            <div class="tip-card">
                <i class="bi bi-lightbulb-fill tip-icon" style="color:#d4f53c;"></i>
                <div>
                    <div class="tip-titulo">¿Nuevo aquí?</div>
                    <div class="tip-desc">Empieza creando tu equipo, luego agrega jugadores y crea tus primeras tácticas predefinidas.</div>
                </div>
            </div>
            <div class="tip-card">
                <i class="bi bi-graph-up-arrow tip-icon" style="color:#60a5fa;"></i>
                <div>
                    <div class="tip-titulo">Mejora las recomendaciones</div>
                    <div class="tip-desc">Cuantos más partidos registres con estadísticas detalladas, más precisas serán las recomendaciones de la IA.</div>
                </div>
            </div>
            <div class="tip-card">
                <i class="bi bi-calendar-check-fill tip-icon" style="color:#23a352;"></i>
                <div>
                    <div class="tip-titulo">Mantén los datos actualizados</div>
                    <div class="tip-desc">Ingresa los resultados de cada fecha de la liga boliviana para que la IA tenga datos frescos del rival.</div>
                </div>
            </div>
        </div>

    </div>

    {{-- ESTILOS --}}
    @push('styles')
    <style>
        .dashboard { max-width: 1100px; }

        /* Bienvenida */
        .welcome-banner {
            background: linear-gradient(135deg, #111 0%, #1a1a1a 100%);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 16px;
            padding: 2rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            overflow: hidden;
        }
        .welcome-banner::before {
            content: '';
            position: absolute;
            right: -40px; top: -40px;
            width: 200px; height: 200px;
            border: 1px solid rgba(212,245,60,0.06);
            border-radius: 50%;
        }
        .welcome-banner::after {
            content: '';
            position: absolute;
            right: -10px; top: -10px;
            width: 120px; height: 120px;
            border: 1px solid rgba(212,245,60,0.04);
            border-radius: 50%;
        }
        .welcome-hora {
            font-size: 0.75rem;
            font-weight: 500;
            letter-spacing: 0.08em;
            color: #d4f53c;
            text-transform: uppercase;
            margin-bottom: 0.4rem;
        }
        .welcome-titulo {
            font-family: 'DM Sans', sans-serif;
            font-size: 1.7rem;
            font-weight: 600;
            color: #f0f0eb;
            margin: 0 0 0.4rem;
        }
        .welcome-titulo span { color: #d4f53c; }
        .welcome-sub {
            font-size: 0.9rem;
            color: #a0a09a;
            margin: 0;
            font-weight: 300;
        }
        .welcome-fecha {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.1rem;
            color: rgba(255,255,255,0.2);
            letter-spacing: 0.08em;
            text-align: right;
            position: relative;
            z-index: 1;
        }

        /* Stats */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 12px;
        }
        .stat-card {
            background: #111;
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 12px;
            padding: 1.25rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .stat-icon {
            width: 44px; height: 44px;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }
        .stat-num {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.8rem;
            color: #f0f0eb;
            line-height: 1;
        }
        .stat-lbl {
            font-size: 0.78rem;
            color: #a0a09a;
            margin-top: 2px;
        }

        /* Section label */
        .section-label {
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #606060;
        }

        /* Quick cards */
        .quick-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 10px;
        }
        .quick-card {
            background: #111;
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 12px;
            padding: 1rem 1.25rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            text-decoration: none;
            color: #f0f0eb;
            transition: border-color 0.15s, background 0.15s, transform 0.1s;
            position: relative;
        }
        .quick-card:hover {
            background: #181818;
            border-color: rgba(255,255,255,0.14);
            color: #f0f0eb;
            transform: translateY(-2px);
        }
        .quick-card.ia {
            border-color: rgba(212,245,60,0.15);
        }
        .quick-card.ia:hover {
            border-color: rgba(212,245,60,0.3);
            background: rgba(212,245,60,0.04);
        }
        .quick-icon {
            width: 40px; height: 40px;
            background: rgba(255,255,255,0.05);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1rem;
            color: #a0a09a;
            flex-shrink: 0;
        }
        .quick-card.ia .quick-icon { background: rgba(212,245,60,0.1); color: #d4f53c; }
        .quick-titulo { font-size: 0.9rem; font-weight: 600; color: #f0f0eb; }
        .quick-desc   { font-size: 0.78rem; color: #606060; margin-top: 1px; }
        .quick-arrow  { margin-left: auto; color: #3a3a3a; font-size: 0.9rem; transition: transform 0.15s, color 0.15s; }
        .quick-card:hover .quick-arrow { transform: translateX(3px); color: #a0a09a; }
        .quick-badge {
            background: rgba(212,245,60,0.12);
            color: #d4f53c;
            font-size: 0.6rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            padding: 2px 8px;
            border-radius: 100px;
            border: 1px solid rgba(212,245,60,0.2);
        }

        /* IA Status */
        .ia-status-card {
            background: #111;
            border: 1px solid rgba(212,245,60,0.12);
            border-radius: 12px;
            padding: 1rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
        }
        .ia-status-left { display: flex; align-items: center; gap: 12px; }
        .ia-dot {
            width: 10px; height: 10px;
            background: #23a352;
            border-radius: 50%;
            box-shadow: 0 0 0 3px rgba(35,163,82,0.2);
            flex-shrink: 0;
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0%, 100% { box-shadow: 0 0 0 3px rgba(35,163,82,0.2); }
            50%       { box-shadow: 0 0 0 6px rgba(35,163,82,0.08); }
        }
        .ia-status-titulo { font-size: 0.9rem; font-weight: 600; color: #f0f0eb; }
        .ia-status-desc   { font-size: 0.78rem; color: #606060; margin-top: 1px; }
        .ia-status-desc strong { color: #a0a09a; }
        .ia-status-btn {
            background: rgba(26,122,60,0.15);
            border: 1px solid rgba(26,122,60,0.3);
            color: #23a352;
            font-size: 0.82rem;
            font-weight: 500;
            padding: 0.45rem 1rem;
            border-radius: 8px;
            text-decoration: none;
            transition: background 0.15s;
            white-space: nowrap;
        }
        .ia-status-btn:hover { background: rgba(26,122,60,0.25); color: #23a352; }

        /* Tips */
        .tips-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 10px;
        }
        .tip-card {
            background: #111;
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 12px;
            padding: 1rem 1.25rem;
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }
        .tip-icon { font-size: 1.1rem; flex-shrink: 0; margin-top: 2px; }
        .tip-titulo { font-size: 0.85rem; font-weight: 600; color: #f0f0eb; margin-bottom: 3px; }
        .tip-desc   { font-size: 0.78rem; color: #606060; line-height: 1.55; }
    </style>
    @endpush

    @push('scripts')
    <script>
        function actualizarReloj() {
            const ahora = new Date();
            const hora = ahora.toLocaleTimeString('es-BO', { hour: '2-digit', minute: '2-digit' });
            const fecha = ahora.toLocaleDateString('es-BO', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
            const horaEl = document.getElementById('hora-actual');
            const fechaEl = document.getElementById('fecha-actual');
            if (horaEl) horaEl.textContent = hora;
            if (fechaEl) fechaEl.textContent = fecha;
        }
        actualizarReloj();
        setInterval(actualizarReloj, 1000);
    </script>
    @endpush

</x-app-layout>