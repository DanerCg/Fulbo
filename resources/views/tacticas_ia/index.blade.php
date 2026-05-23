<x-app-layout>

    <x-slot name="header">
        <h2 class="fw-bold text-white">
            <i class="bi bi-cpu-fill me-2"></i> Recomendaciones Tácticas IA
        </h2>
    </x-slot>

    <div class="container-fluid">

        {{-- ALERTAS --}}
        @if(session('success'))
            <div class="alert alert-dismissible fade show border-0 mb-4"
                 style="background:rgba(22,163,74,0.15);border-left:3px solid #16a34a !important;color:#86efac;">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" style="filter:invert(1);opacity:0.5;"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-dismissible fade show border-0 mb-4"
                 style="background:rgba(220,38,38,0.15);border-left:3px solid #dc2626 !important;color:#fca5a5;">
                <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" style="filter:invert(1);opacity:0.5;"></button>
            </div>
        @endif

        {{-- HEADER --}}
        <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
            <div>
                <div style="font-size:0.72rem;font-weight:600;letter-spacing:0.1em;text-transform:uppercase;color:#606060;">
                    Inteligencia Artificial
                </div>
                <div style="font-size:1.05rem;font-weight:600;color:#f0f0eb;">
                    Motor de Análisis Táctico
                    <span style="background:rgba(212,245,60,0.12);border:1px solid rgba(212,245,60,0.2);
                                 color:#d4f53c;font-size:0.6rem;font-weight:700;letter-spacing:0.06em;
                                 padding:2px 8px;border-radius:100px;margin-left:8px;">
                </div>
            </div>
            <a href="{{ route('tacticas.crear_partido') }}" class="btn-nuevo">
                <i class="bi bi-plus-lg"></i> Ingresar Partido
            </a>
        </div>

        @if($equipos->isEmpty())
            {{-- Sin equipos --}}
            <div class="empty-state">
                <i class="bi bi-exclamation-triangle" style="font-size:2.5rem;color:#f59e0b;display:block;margin-bottom:1rem;"></i>
                <div style="font-size:1rem;font-weight:600;color:#f0f0eb;margin-bottom:0.5rem;">No hay equipos vinculados</div>
                <div style="font-size:0.85rem;color:#606060;">Vincula los equipos desde la base de datos para poder usar el sistema de IA.</div>
            </div>
        @else
            <div class="row g-4">

                {{-- FORMULARIO --}}
                <div class="col-lg-7">
                    <div class="form-section">
                        <div class="form-section-title">
                            <i class="bi bi-search"></i> ¿Contra quién vas a jugar?
                        </div>

                        <form action="{{ route('tacticas.recomendaciones') }}" method="POST">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label-custom">Mi equipo</label>
                                    <select name="mi_equipo_id" class="form-input-custom" required>
                                        <option value="">— Selecciona tu equipo —</option>
                                        @foreach($equipos as $equipo)
                                            <option value="{{ $equipo->id }}">{{ $equipo->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label-custom">Equipo rival</label>
                                    <select name="rival_id" class="form-input-custom" required>
                                        <option value="">— Selecciona el rival —</option>
                                        @foreach($equipos as $equipo)
                                            <option value="{{ $equipo->id }}">{{ $equipo->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label-custom">Partidos a analizar</label>
                                    <select name="ultimos_n" class="form-input-custom">
                                        <option value="5">Últimos 5 partidos</option>
                                        <option value="8">Últimos 8 partidos</option>
                                        <option value="10">Últimos 10 partidos</option>
                                        <option value="15">Últimos 15 partidos</option>
                                    </select>
                                </div>
                            </div>

                            <button type="submit" class="btn-analizar mt-4">
                                <i class="bi bi-cpu-fill"></i> Generar Recomendaciones
                            </button>
                        </form>
                    </div>
                </div>

                {{-- PANEL INFO --}}
                <div class="col-lg-5">

                    {{-- Estado del motor --}}
                    <div class="form-section mb-3">
                        <div class="form-section-title">
                            <i class="bi bi-activity"></i> Estado del motor
                        </div>
                        <div style="display:flex;align-items:center;gap:10px;margin-bottom:1rem;">
                            <div class="dot-pulse"></div>
                            <div>
                                <div style="font-size:0.85rem;font-weight:600;color:#f0f0eb;">Activo y listo</div>
                                <div style="font-size:0.72rem;color:#606060;">Conectado a http://127.0.0.1:8001</div>
                            </div>
                        </div>
                        <div style="display:flex;gap:10px;">
                            <div class="stat-mini">
                                <div class="stat-mini-num">{{ $equipos->count() }}</div>
                                <div class="stat-mini-lbl">Equipos</div>
                            </div>
                            <div class="stat-mini">
                                <div class="stat-mini-num">500+</div>
                                <div class="stat-mini-lbl">Partidos</div>
                            </div>
                            <div class="stat-mini">
                                <div class="stat-mini-num">95%</div>
                                <div class="stat-mini-lbl">Conf. máx</div>
                            </div>
                        </div>
                    </div>

                    {{-- Qué analiza --}}
                    <div class="form-section">
                        <div class="form-section-title">
                            <i class="bi bi-lightbulb"></i> ¿Qué analiza la IA?
                        </div>
                        <div style="display:flex;flex-direction:column;gap:8px;">
                            @foreach([
                                ['bi-graph-up-arrow', '#60a5fa', 'Forma reciente del rival (victorias, empates, derrotas)'],
                                ['bi-bullseye',       '#f87171', 'Capacidad goleadora y debilidades defensivas'],
                                ['bi-grid-3x3-gap',   '#4ade80', 'Formación habitual del rival'],
                                ['bi-lightning-fill',  '#fde047', 'Recomendaciones de ataque y defensa'],
                                ['bi-shield-check',    '#c084fc', 'Formación sugerida para contrarrestar'],
                            ] as [$icon, $color, $text])
                            <div style="display:flex;align-items:flex-start;gap:10px;">
                                <i class="bi {{ $icon }}" style="color:{{ $color }};font-size:0.85rem;margin-top:2px;flex-shrink:0;"></i>
                                <span style="font-size:0.8rem;color:#a0a09a;line-height:1.5;">{{ $text }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>

                </div>

            </div>
        @endif

    </div>

    @push('styles')
    <style>
        .btn-nuevo {
            background:#1a7a3c;color:#fff;border:none;border-radius:8px;
            padding:0.5rem 1.1rem;font-size:0.875rem;font-weight:500;
            font-family:'DM Sans',sans-serif;cursor:pointer;
            display:inline-flex;align-items:center;gap:7px;
            transition:background 0.15s,transform 0.1s;text-decoration:none;
        }
        .btn-nuevo:hover{background:#23a352;transform:translateY(-1px);color:#fff;}

        .form-section{background:#111;border:1px solid rgba(255,255,255,0.06);border-radius:14px;padding:1.25rem;}
        .form-section-title{font-size:0.72rem;font-weight:600;letter-spacing:0.1em;text-transform:uppercase;
            color:#606060;margin-bottom:1rem;display:flex;align-items:center;gap:6px;}
        .form-section-title i{color:#3a3a3a;}

        .form-label-custom{display:block;font-size:0.78rem;font-weight:500;color:#a0a09a;margin-bottom:5px;}
        .form-input-custom{width:100%;background:#1a1a1a;border:1px solid rgba(255,255,255,0.1);border-radius:8px;
            color:#f0f0eb;font-size:0.875rem;font-family:'DM Sans',sans-serif;padding:0.5rem 0.85rem;
            transition:border-color 0.15s,box-shadow 0.15s;-webkit-appearance:none;}
        .form-input-custom:focus{outline:none;border-color:#1a7a3c;box-shadow:0 0 0 3px rgba(26,122,60,0.2);}
        .form-input-custom option{background:#1a1a1a;color:#f0f0eb;}

        .btn-analizar{
            background:linear-gradient(135deg,#1a7a3c,#23a352);border:none;color:#fff;border-radius:10px;
            padding:0.85rem 2rem;font-size:0.95rem;font-weight:600;width:100%;
            font-family:'DM Sans',sans-serif;cursor:pointer;
            display:inline-flex;align-items:center;justify-content:center;gap:8px;
            transition:opacity 0.15s,transform 0.1s;
            box-shadow:0 4px 16px rgba(26,122,60,0.3);
        }
        .btn-analizar:hover{opacity:0.9;transform:translateY(-1px);}

        .empty-state{
            background:#111;border:1px solid rgba(255,255,255,0.06);border-radius:14px;
            padding:3rem;text-align:center;
        }

        /* Dot pulse */
        .dot-pulse{
            width:10px;height:10px;border-radius:50%;background:#23a352;flex-shrink:0;
            box-shadow:0 0 0 3px rgba(35,163,82,0.2);
            animation:pulse 2s infinite;
        }
        @keyframes pulse{
            0%,100%{box-shadow:0 0 0 3px rgba(35,163,82,0.2);}
            50%{box-shadow:0 0 0 6px rgba(35,163,82,0.08);}
        }

        /* Mini stats */
        .stat-mini{
            flex:1;background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.06);
            border-radius:10px;padding:0.75rem;text-align:center;
        }
        .stat-mini-num{font-family:'Bebas Neue',sans-serif;font-size:1.4rem;color:#d4f53c;line-height:1;}
        .stat-mini-lbl{font-size:0.68rem;color:#606060;margin-top:2px;}
    </style>
    @endpush

</x-app-layout>