<x-entrenador-layout>
    <x-slot name="header">
        <h2 class="fw-bold text-white">
            <i class="bi bi-grid-fill me-2"></i> Dashboard
        </h2>
    </x-slot>

    <div class="dashboard">

        {{-- BIENVENIDA --}}
        <div class="welcome-banner mb-4">
            <div class="welcome-text">
                <div class="welcome-hora" id="hora-actual"></div>
                <h1 class="welcome-titulo">
                    Hola, <span>{{ Auth::user()->name }}</span>
                </h1>
                <p class="welcome-sub">
                    @if($equipo)
                        Entrenador de <strong style="color:var(--acento);">{{ $equipo->nombre }}</strong>. ¿Qué preparamos hoy?
                    @else
                        Bienvenido a tu panel de entrenador.
                    @endif
                </p>
            </div>
            <div class="welcome-fecha" id="fecha-actual"></div>
        </div>

        @if(!$equipo)
            {{-- Sin equipo --}}
            <div style="background:#111;border:1px solid rgba(255,255,255,0.06);border-radius:14px;padding:3rem;text-align:center;">
                <i class="bi bi-exclamation-triangle" style="font-size:2.5rem;color:#f59e0b;display:block;margin-bottom:1rem;"></i>
                <div style="font-size:1rem;font-weight:600;color:#f0f0eb;margin-bottom:0.5rem;">No tienes un equipo asignado</div>
                <div style="font-size:0.85rem;color:#606060;">Contacta con el administrador para que te asigne un equipo.</div>
            </div>
        @else

        {{-- STATS --}}
        <div class="stats-grid mb-4">
            <div class="stat-card">
                <div class="stat-icon" style="background:rgba(37,99,235,0.15);color:#60a5fa;">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div class="stat-info">
                    <div class="stat-num">{{ $totalJugadores }}</div>
                    <div class="stat-lbl">Jugadores en plantilla</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background:rgba(212,245,60,0.12);color:#d4f53c;">
                    <i class="bi bi-diagram-3-fill"></i>
                </div>
                <div class="stat-info">
                    <div class="stat-num">{{ $totalTacticas }}</div>
                    <div class="stat-lbl">Tácticas creadas</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background:rgba(234,179,8,0.15);color:#fde047;">
                    <i class="bi bi-trophy-fill"></i>
                </div>
                <div class="stat-info">
                    <div class="stat-num">{{ $competiciones }}</div>
                    <div class="stat-lbl">Competiciones activas</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background:rgba(96,165,250,0.12);color:#60a5fa;">
                    <i class="bi bi-cpu-fill"></i>
                </div>
                <div class="stat-info">
                    <div class="stat-num">IA</div>
                    <div class="stat-lbl">Análisis táctico activo</div>
                </div>
            </div>
        </div>

        <div class="row g-4">

            {{-- INFO DEL EQUIPO --}}
            <div class="col-lg-4">
                <div class="info-section mb-3">
                    <div class="info-section-title">
                        <i class="bi bi-shield-fill"></i> Mi Equipo
                    </div>
                    <div style="display:flex;align-items:center;gap:14px;margin-bottom:1.25rem;">
                        @if($equipo->logo)
                            <img src="{{ asset('storage/'.$equipo->logo) }}"
                                 style="width:56px;height:56px;border-radius:50%;object-fit:cover;border:2px solid rgba(255,255,255,0.1);">
                        @else
                            <div style="width:56px;height:56px;border-radius:50%;background:rgba(30,64,175,0.3);
                                        display:flex;align-items:center;justify-content:center;
                                        font-family:'Bebas Neue',sans-serif;font-size:1.2rem;color:#60a5fa;">
                                {{ substr($equipo->nombre, 0, 2) }}
                            </div>
                        @endif
                        <div>
                            <div style="font-size:1rem;font-weight:700;color:#f0f0eb;">{{ $equipo->nombre }}</div>
                            <div style="font-size:0.75rem;color:#606060;">{{ $equipo->ciudad ?? 'Sin ciudad' }}</div>
                        </div>
                    </div>

                    @foreach([
                        ['bi-person-tie', 'Entrenador', $equipo->entrenador ?? 'No asignado'],
                        ['bi-flag-fill', 'Federación', $equipo->federacion?->nombre ?? '—'],
                        ['bi-diagram-3', 'División', $equipo->division?->nombre ?? '—'],
                    ] as [$icon, $lbl, $val])
                    <div style="display:flex;justify-content:space-between;align-items:center;
                                padding:0.6rem 0;border-bottom:1px solid rgba(255,255,255,0.04);">
                        <span style="font-size:0.75rem;color:#606060;display:flex;align-items:center;gap:6px;">
                            <i class="bi {{ $icon }}"></i>{{ $lbl }}
                        </span>
                        <span style="font-size:0.82rem;color:#f0f0eb;font-weight:500;">{{ $val }}</span>
                    </div>
                    @endforeach
                </div>

                {{-- IA STATUS --}}
                <div class="info-section">
                    <div class="info-section-title">
                        <i class="bi bi-cpu-fill"></i> Motor IA
                    </div>
                    <div style="display:flex;align-items:center;gap:10px;margin-bottom:1rem;">
                        <div class="dot-pulse"></div>
                        <div>
                            <div style="font-size:0.85rem;font-weight:600;color:#f0f0eb;">Activo</div>
                            <div style="font-size:0.72rem;color:#606060;">http://127.0.0.1:8001</div>
                        </div>
                    </div>
                    <a href="{{ route('entrenador.ia.index') }}" class="btn-ia w-100">
                        <i class="bi bi-cpu-fill"></i> Ir a Recomendaciones IA
                    </a>
                </div>
            </div>

            {{-- ACCESOS RÁPIDOS --}}
            <div class="col-lg-8">
                <div style="font-size:0.7rem;font-weight:600;letter-spacing:0.1em;text-transform:uppercase;color:#606060;margin-bottom:0.75rem;">
                    Accesos rápidos
                </div>
                <div class="quick-grid mb-4">
                    <a href="{{ route('entrenador.plantilla.index') }}" class="quick-card">
                        <div class="quick-icon"><i class="bi bi-people-fill"></i></div>
                        <div class="quick-info">
                            <div class="quick-titulo">Mi Plantilla</div>
                            <div class="quick-desc">Ver todos los jugadores de tu equipo</div>
                        </div>
                        <i class="bi bi-arrow-right quick-arrow"></i>
                    </a>
                    <a href="{{ route('entrenador.tacticas.index') }}" class="quick-card">
                        <div class="quick-icon"><i class="bi bi-diagram-3-fill"></i></div>
                        <div class="quick-info">
                            <div class="quick-titulo">Mis Tácticas</div>
                            <div class="quick-desc">Gestiona tus sistemas de juego</div>
                        </div>
                        <i class="bi bi-arrow-right quick-arrow"></i>
                    </a>
                    <a href="{{ route('entrenador.partidos.index') }}" class="quick-card">
                        <div class="quick-icon"><i class="bi bi-calendar-event-fill"></i></div>
                        <div class="quick-info">
                            <div class="quick-titulo">Mis Partidos</div>
                            <div class="quick-desc">Historial y resultados del equipo</div>
                        </div>
                        <i class="bi bi-arrow-right quick-arrow"></i>
                    </a>
                    <a href="{{ route('entrenador.ia.index') }}" class="quick-card ia">
                        <div class="quick-icon"><i class="bi bi-cpu-fill"></i></div>
                        <div class="quick-info">
                            <div class="quick-titulo">Recomendaciones IA</div>
                            <div class="quick-desc">Analiza al rival con inteligencia artificial</div>
                        </div>
                        <span class="quick-badge">NUEVO</span>
                        <i class="bi bi-arrow-right quick-arrow"></i>
                    </a>
                </div>

                {{-- Competiciones --}}
                @if($competicionesDetalle && count($competicionesDetalle) > 0)
                <div style="font-size:0.7rem;font-weight:600;letter-spacing:0.1em;text-transform:uppercase;color:#606060;margin-bottom:0.75rem;">
                    Competiciones activas
                </div>
                <div style="display:flex;flex-direction:column;gap:8px;">
                    @foreach($competicionesDetalle as $comp)
                    <div style="background:#111;border:1px solid rgba(255,255,255,0.06);border-radius:10px;
                                padding:0.85rem 1rem;display:flex;align-items:center;gap:12px;">
                        <div style="width:36px;height:36px;border-radius:8px;background:rgba(234,179,8,0.12);
                                    border:1px solid rgba(234,179,8,0.2);display:flex;align-items:center;
                                    justify-content:center;color:#fde047;flex-shrink:0;">
                            <i class="bi bi-trophy-fill"></i>
                        </div>
                        <div>
                            <div style="font-size:0.875rem;font-weight:600;color:#f0f0eb;">{{ $comp->nombre ?? '—' }}</div>
                            <div style="font-size:0.72rem;color:#606060;">{{ $comp->temporada ?? 'Temporada actual' }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>

        </div>
        @endif
    </div>

    @push('styles')
    <style>
        :root {
            --acento: #60a5fa;
            --azul: #1e40af;
        }
        .dashboard { max-width: 1100px; }

        .welcome-banner {
            background: linear-gradient(135deg, #111 0%, #1a1a1a 100%);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 16px;
            padding: 2rem;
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
            border: 1px solid rgba(96,165,250,0.06);
            border-radius: 50%;
        }
        .welcome-hora { font-size:0.75rem;font-weight:500;letter-spacing:0.08em;color:#60a5fa;text-transform:uppercase;margin-bottom:0.4rem; }
        .welcome-titulo { font-family:'DM Sans',sans-serif;font-size:1.7rem;font-weight:600;color:#f0f0eb;margin:0 0 0.4rem; }
        .welcome-titulo span { color:#60a5fa; }
        .welcome-sub { font-size:0.9rem;color:#a0a09a;margin:0;font-weight:300; }
        .welcome-fecha { font-family:'Bebas Neue',sans-serif;font-size:1.1rem;color:rgba(255,255,255,0.2);letter-spacing:0.08em;text-align:right;position:relative;z-index:1; }

        .stats-grid { display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:12px; }
        .stat-card { background:#111;border:1px solid rgba(255,255,255,0.06);border-radius:12px;padding:1.25rem;display:flex;align-items:center;gap:1rem; }
        .stat-icon { width:44px;height:44px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0; }
        .stat-num { font-family:'Bebas Neue',sans-serif;font-size:1.8rem;color:#f0f0eb;line-height:1; }
        .stat-lbl { font-size:0.78rem;color:#a0a09a;margin-top:2px; }

        .info-section { background:#111;border:1px solid rgba(255,255,255,0.06);border-radius:14px;padding:1.25rem;margin-bottom:0.75rem; }
        .info-section-title { font-size:0.72rem;font-weight:600;letter-spacing:0.1em;text-transform:uppercase;color:#606060;margin-bottom:1rem;display:flex;align-items:center;gap:6px; }
        .info-section-title i { color:#3a3a3a; }

        .quick-grid { display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:10px; }
        .quick-card { background:#111;border:1px solid rgba(255,255,255,0.06);border-radius:12px;padding:1rem 1.25rem;
            display:flex;align-items:center;gap:1rem;text-decoration:none;color:#f0f0eb;
            transition:border-color 0.15s,background 0.15s,transform 0.1s; }
        .quick-card:hover { background:#181818;border-color:rgba(255,255,255,0.14);color:#f0f0eb;transform:translateY(-2px); }
        .quick-card.ia { border-color:rgba(96,165,250,0.15); }
        .quick-card.ia:hover { border-color:rgba(96,165,250,0.3);background:rgba(96,165,250,0.04); }
        .quick-icon { width:40px;height:40px;background:rgba(255,255,255,0.05);border-radius:10px;
            display:flex;align-items:center;justify-content:center;font-size:1.1rem;color:#a0a09a;flex-shrink:0; }
        .quick-card.ia .quick-icon { background:rgba(96,165,250,0.1);color:#60a5fa; }
        .quick-titulo { font-size:0.9rem;font-weight:600;color:#f0f0eb; }
        .quick-desc { font-size:0.78rem;color:#606060;margin-top:1px; }
        .quick-arrow { margin-left:auto;color:#3a3a3a;font-size:0.9rem;transition:transform 0.15s,color 0.15s; }
        .quick-card:hover .quick-arrow { transform:translateX(3px);color:#a0a09a; }
        .quick-badge { background:rgba(96,165,250,0.12);color:#60a5fa;font-size:0.6rem;font-weight:700;
            letter-spacing:0.06em;padding:2px 8px;border-radius:100px;border:1px solid rgba(96,165,250,0.2); }

        .btn-ia { background:rgba(30,64,175,0.2);border:1px solid rgba(30,64,175,0.35);color:#60a5fa;
            border-radius:8px;padding:0.6rem 1rem;font-size:0.85rem;font-weight:500;cursor:pointer;
            display:flex;align-items:center;justify-content:center;gap:7px;text-decoration:none;
            transition:background 0.15s;font-family:'DM Sans',sans-serif; }
        .btn-ia:hover { background:rgba(30,64,175,0.35);color:#60a5fa; }

        .dot-pulse { width:10px;height:10px;border-radius:50%;background:#23a352;flex-shrink:0;
            box-shadow:0 0 0 3px rgba(35,163,82,0.2);animation:pulse 2s infinite; }
        @keyframes pulse { 0%,100%{box-shadow:0 0 0 3px rgba(35,163,82,0.2);} 50%{box-shadow:0 0 0 6px rgba(35,163,82,0.08);} }
    </style>
    @endpush

    @push('scripts')
    <script>
        function actualizarReloj() {
            const ahora = new Date();
            const hora  = ahora.toLocaleTimeString('es-BO', { hour: '2-digit', minute: '2-digit' });
            const fecha = ahora.toLocaleDateString('es-BO', { weekday:'long', day:'numeric', month:'long', year:'numeric' });
            const h = document.getElementById('hora-actual');
            const f = document.getElementById('fecha-actual');
            if (h) h.textContent = hora;
            if (f) f.textContent = fecha;
        }
        actualizarReloj();
        setInterval(actualizarReloj, 1000);
    </script>
    @endpush

</x-entrenador-layout>