<x-entrenador-layout>

    <x-slot name="header">
        <h2 class="fw-bold text-white">
            <i class="bi bi-cpu-fill me-2"></i> Análisis Táctico IA
        </h2>
    </x-slot>

    <div class="container-fluid">

        {{-- HEADER PARTIDO --}}
        <div class="partido-header mb-4">
            <div class="partido-equipo">
                @if($miEquipo->logo)
                    <img src="{{ asset('storage/'.$miEquipo->logo) }}" class="partido-logo">
                @else
                    <div class="partido-logo-placeholder">{{ substr($miEquipo->nombre,0,2) }}</div>
                @endif
                <div>
                    <div style="font-size:0.7rem;color:#60a5fa;font-weight:600;letter-spacing:0.08em;text-transform:uppercase;">Mi Equipo</div>
                    <div style="font-size:1.1rem;font-weight:700;color:#f0f0eb;">{{ $miEquipo->nombre }}</div>
                </div>
            </div>

            <div style="display:flex;flex-direction:column;align-items:center;gap:4px;">
                <div style="font-family:'Bebas Neue',sans-serif;font-size:1.5rem;color:#3a3a3a;letter-spacing:0.1em;">VS</div>
                <span style="background:rgba(30,64,175,0.15);border:1px solid rgba(96,165,250,0.2);
                             color:#60a5fa;font-size:0.65rem;font-weight:700;padding:3px 10px;border-radius:100px;">
                    Análisis IA
                </span>
            </div>

            <div class="partido-equipo" style="text-align:right;justify-content:flex-end;">
                <div>
                    <div style="font-size:0.7rem;color:#f87171;font-weight:600;letter-spacing:0.08em;text-transform:uppercase;">Rival</div>
                    <div style="font-size:1.1rem;font-weight:700;color:#f0f0eb;">{{ $rival->nombre }}</div>
                </div>
                @if($rival->logo)
                    <img src="{{ asset('storage/'.$rival->logo) }}" class="partido-logo">
                @else
                    <div class="partido-logo-placeholder" style="background:rgba(220,38,38,0.2);color:#f87171;">
                        {{ substr($rival->nombre,0,2) }}
                    </div>
                @endif
            </div>
        </div>

        {{-- CABECERA DE CONFIANZA --}}
        <div class="confianza-bar mb-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-cpu-fill" style="color:#60a5fa;"></i>
                    <span class="text-muted small">Análisis basado en los últimos</span>
                    <span class="badge-partidos">{{ $recomendaciones['partidos_analizados'] }} partidos</span>
                    <span class="text-muted small">del rival</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    @php $confianza = $recomendaciones['confianza'] * 100; @endphp
                    <span class="text-muted small">Confianza del modelo:</span>
                    <div class="confianza-pill {{ $confianza >= 75 ? 'alta' : ($confianza >= 60 ? 'media' : 'baja') }}">
                        {{ $confianza }}%
                    </div>
                </div>
            </div>

            <div class="confianza-track mt-2">
                <div class="confianza-fill {{ $confianza >= 75 ? 'alta' : ($confianza >= 60 ? 'media' : 'baja') }}"
                     style="width: {{ $confianza }}%"></div>
            </div>
        </div>

        {{-- ESTILO IA detectado --}}
        @if(isset($recomendaciones['estilo_rival_ia']) && $recomendaciones['estilo_rival_ia'] !== 'sin_modelo')
        <div class="estilo-ia-banner mb-4">
            <div class="d-flex align-items-center gap-3 flex-wrap">
                <div class="ia-icon-box">
                    <i class="bi bi-robot"></i>
                </div>
                <div>
                    <div class="ia-label">Estilo detectado por IA</div>
                    <div class="ia-value">{{ ucfirst(str_replace('_', ' ', $recomendaciones['estilo_rival_ia'])) }}</div>
                </div>
                @if(isset($recomendaciones['analisis_rival']['descripcion_estilo']))
                <div class="ia-desc ms-2">{{ $recomendaciones['analisis_rival']['descripcion_estilo'] }}</div>
                @endif
            </div>
        </div>
        @endif

        <div class="row g-4">

            {{-- COLUMNA IZQUIERDA: ANÁLISIS DEL RIVAL --}}
            <div class="col-lg-5">

                <div class="panel mb-4">
                    <div class="panel-header rival-header">
                        <h5 class="mb-0 text-white fw-bold">
                            <i class="bi bi-bar-chart-fill me-2"></i>Análisis de {{ $rival->nombre }}
                        </h5>
                    </div>
                    <div class="panel-body">

                        {{-- Forma reciente --}}
                        <div class="mb-4">
                            <div class="section-label">Forma reciente</div>
                            <div class="d-flex gap-2 flex-wrap mt-1">
                                @foreach(str_split($recomendaciones['analisis_rival']['forma_reciente']) as $r)
                                    <div class="forma-badge {{ $r == 'W' ? 'win' : ($r == 'D' ? 'draw' : 'loss') }}">
                                        {{ $r == 'W' ? 'G' : ($r == 'D' ? 'E' : 'P') }}
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- Stats numéricos --}}
                        <div class="row g-2 mb-4">
                            <div class="col-6">
                                <div class="stat-card">
                                    <div class="stat-label">Goles a favor</div>
                                    <div class="stat-value danger">{{ $recomendaciones['analisis_rival']['promedio_goles_a_favor'] }}</div>
                                    <div class="stat-bar">
                                        <div class="stat-bar-fill danger" style="width:{{ min($recomendaciones['analisis_rival']['promedio_goles_a_favor'] * 25, 100) }}%"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="stat-card">
                                    <div class="stat-label">Goles en contra</div>
                                    <div class="stat-value success">{{ $recomendaciones['analisis_rival']['promedio_goles_en_contra'] }}</div>
                                    <div class="stat-bar">
                                        <div class="stat-bar-fill success" style="width:{{ min($recomendaciones['analisis_rival']['promedio_goles_en_contra'] * 25, 100) }}%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Tendencia y Formación --}}
                        <div class="row g-2 mb-4">
                            <div class="col-6">
                                <div class="section-label">Tendencia</div>
                                <div class="tag-pill mt-1">{{ ucfirst($recomendaciones['analisis_rival']['tendencia']) }}</div>
                            </div>
                            <div class="col-6">
                                <div class="section-label">Formación habitual</div>
                                @php $formHabitual = $recomendaciones['analisis_rival']['formacion_habitual'] ?? 'Sin datos'; @endphp
                                <div class="tag-pill formacion mt-1">{{ $formHabitual }}</div>
                            </div>
                        </div>

                        <div class="divider mb-4"></div>

                        {{-- Fortalezas --}}
                        <div class="mb-3">
                            <div class="section-label mb-2">
                                <i class="bi bi-check-circle-fill text-success me-1"></i>Fortalezas
                            </div>
                            @foreach($recomendaciones['analisis_rival']['fortalezas'] as $f)
                                <div class="item-row success mb-1">
                                    <i class="bi bi-chevron-right me-1"></i>{{ $f }}
                                </div>
                            @endforeach
                        </div>

                        {{-- Debilidades --}}
                        <div>
                            <div class="section-label mb-2">
                                <i class="bi bi-x-circle-fill text-danger me-1"></i>Debilidades
                            </div>
                            @foreach($recomendaciones['analisis_rival']['debilidades'] as $d)
                                <div class="item-row danger mb-1">
                                    <i class="bi bi-chevron-right me-1"></i>{{ $d }}
                                </div>
                            @endforeach
                        </div>

                    </div>
                </div>

                {{-- GRÁFICO RADAR --}}
                <div class="panel mb-4">
                    <div class="panel-title">
                        <i class="bi bi-graph-up me-1"></i>Estadísticas visuales del rival
                    </div>
                    <div class="panel-body">
                        <canvas id="statsChart" height="220"></canvas>
                    </div>
                </div>

                {{-- Botón volver --}}
                <a href="{{ route('entrenador.ia.index') }}" class="btn-volver">
                    <i class="bi bi-arrow-left"></i> Nuevo análisis
                </a>

            </div>

            {{-- COLUMNA DERECHA: RECOMENDACIONES + CANCHA --}}
            <div class="col-lg-7">

                {{-- Estilo y formación sugerida --}}
                <div class="row g-3 mb-4">
                    <div class="col-md-7">
                        <div class="panel h-100">
                            <div class="panel-title">
                                <i class="bi bi-controller me-1"></i>Estilo de juego
                            </div>
                            <div class="panel-body">
                                <div class="estilo-texto">{{ $recomendaciones['recomendaciones']['estilo'] }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="panel h-100 text-center">
                            <div class="panel-title">
                                <i class="bi bi-grid-3x3-gap me-1"></i>Formación sugerida
                            </div>
                            <div class="panel-body d-flex align-items-center justify-content-center">
                                <div class="formacion-grande">{{ $recomendaciones['recomendaciones']['formacion_sugerida'] }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- DIAGRAMA DE CANCHA --}}
                @php
                    $formacion = explode(' ', $recomendaciones['recomendaciones']['formacion_sugerida'])[0];
                    $partes = explode('-', $formacion);
                @endphp
                <div class="panel mb-4">
                    <div class="panel-title">
                        <i class="bi bi-grid-3x3-gap-fill me-1"></i>Diagrama de formación sugerida: {{ $formacion }}
                    </div>
                    <div class="d-flex justify-content-center py-3">
                        <div class="cancha-ia">
                            <div class="linea-media-ia"></div>
                            <div class="circulo-ia"></div>
                            <div class="area-ia area-sup-ia"></div>
                            <div class="area-ia area-inf-ia"></div>

                            <div class="jugador-ia" style="left:50%; top:88%;">
                                <div class="dot-ia dot-gk">GK</div>
                            </div>

                            @php
                                $colores = ['dot-def', 'dot-mid', 'dot-att', 'dot-att'];
                                $alturas = [72, 52, 32, 15];
                            @endphp

                            @foreach($partes as $i => $n)
                                @php
                                    $n = (int)$n;
                                    $color = $colores[$i] ?? 'dot-mid';
                                    $top = $alturas[$i] ?? 20;
                                @endphp
                                @for($j = 0; $j < $n; $j++)
                                    @php $left = $n > 1 ? 10 + ($j * (80 / ($n - 1))) : 50; @endphp
                                    <div class="jugador-ia" style="left:{{ $left }}%; top:{{ $top }}%;">
                                        <div class="dot-ia {{ $color }}"></div>
                                    </div>
                                @endfor
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- ATAQUE Y DEFENSA --}}
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="panel h-100">
                            <div class="panel-header ataque-header">
                                <i class="bi bi-lightning-fill me-1"></i>Ataque
                            </div>
                            <div class="panel-body">
                                @foreach($recomendaciones['recomendaciones']['ataque'] as $a)
                                    <div class="recom-item {{ str_starts_with($a, '[IA]') ? 'ia' : '' }} mb-2">
                                        @if(str_starts_with($a, '[IA]'))
                                            <span class="ia-tag">IA</span>
                                            <span>{{ substr($a, 5) }}</span>
                                        @else
                                            <i class="bi bi-arrow-right-circle-fill text-warning me-2"></i>
                                            <span>{{ $a }}</span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="panel h-100">
                            <div class="panel-header defensa-header">
                                <i class="bi bi-shield-fill me-1"></i>Defensa
                            </div>
                            <div class="panel-body">
                                @foreach($recomendaciones['recomendaciones']['defensa'] as $d)
                                    <div class="recom-item {{ str_starts_with($d, '[IA]') ? 'ia' : '' }} mb-2">
                                        @if(str_starts_with($d, '[IA]'))
                                            <span class="ia-tag">IA</span>
                                            <span>{{ substr($d, 5) }}</span>
                                        @else
                                            <i class="bi bi-shield-check text-primary me-2"></i>
                                            <span>{{ $d }}</span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ALERTAS --}}
                @if(!empty($recomendaciones['recomendaciones']['alertas']) && $recomendaciones['recomendaciones']['alertas'][0] !== 'Sin alertas especiales detectadas')
                <div class="alertas-box">
                    <div class="alertas-title">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>Alertas
                    </div>
                    @foreach($recomendaciones['recomendaciones']['alertas'] as $alerta)
                        <div class="alerta-item">
                            <i class="bi bi-chevron-right me-1"></i>{{ $alerta }}
                        </div>
                    @endforeach
                </div>
                @endif

            </div>
        </div>
    </div>

    @push('styles')
    <style>
        /* HEADER PARTIDO */
        .partido-header{background:#111;border:1px solid rgba(255,255,255,0.06);border-radius:14px;padding:1.5rem;display:flex;align-items:center;justify-content:space-between;gap:1rem;flex-wrap:wrap;}
        .partido-equipo{display:flex;align-items:center;gap:14px;flex:1;}
        .partido-logo{width:56px;height:56px;border-radius:50%;object-fit:cover;border:2px solid rgba(255,255,255,0.1);box-shadow:0 4px 12px rgba(0,0,0,0.3);}
        .partido-logo-placeholder{width:56px;height:56px;border-radius:50%;background:rgba(30,64,175,0.2);border:2px solid rgba(96,165,250,0.2);display:flex;align-items:center;justify-content:center;font-family:'Bebas Neue',sans-serif;font-size:1.1rem;color:#60a5fa;}

        /* CONFIANZA BAR */
        .confianza-bar {
            background: #111;
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 14px;
            padding: 1rem 1.25rem;
        }
        .badge-partidos {
            background: rgba(46,125,50,0.2);
            color: #4ade80;
            border: 1px solid rgba(74,222,128,0.2);
            border-radius: 20px;
            padding: 2px 10px;
            font-size: 0.78rem;
            font-weight: 600;
        }
        .confianza-pill {
            border-radius: 20px;
            padding: 3px 12px;
            font-size: 0.8rem;
            font-weight: 700;
        }
        .confianza-pill.alta { background: rgba(74,222,128,0.15); color: #4ade80; border: 1px solid rgba(74,222,128,0.3); }
        .confianza-pill.media { background: rgba(250,204,21,0.15); color: #facc15; border: 1px solid rgba(250,204,21,0.3); }
        .confianza-pill.baja { background: rgba(156,163,175,0.15); color: #9ca3af; border: 1px solid rgba(156,163,175,0.3); }
        .confianza-track {
            height: 4px;
            background: rgba(255,255,255,0.06);
            border-radius: 99px;
            overflow: hidden;
        }
        .confianza-fill {
            height: 100%;
            border-radius: 99px;
            transition: width 1s ease;
        }
        .confianza-fill.alta { background: linear-gradient(90deg, #16a34a, #4ade80); }
        .confianza-fill.media { background: linear-gradient(90deg, #ca8a04, #facc15); }
        .confianza-fill.baja { background: linear-gradient(90deg, #4b5563, #9ca3af); }

        /* ESTILO IA BANNER */
        .estilo-ia-banner {
            background: linear-gradient(135deg, rgba(96,165,250,0.08), rgba(139,92,246,0.08));
            border: 1px solid rgba(96,165,250,0.2);
            border-radius: 14px;
            padding: 1rem 1.25rem;
        }
        .ia-icon-box {
            width: 42px; height: 42px;
            background: rgba(96,165,250,0.15);
            border: 1px solid rgba(96,165,250,0.3);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            color: #60a5fa;
            flex-shrink: 0;
        }
        .ia-label {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #60a5fa;
            font-weight: 600;
        }
        .ia-value {
            font-size: 1rem;
            font-weight: 700;
            color: #f0f0eb;
        }
        .ia-desc {
            font-size: 0.8rem;
            color: #606060;
            border-left: 2px solid rgba(96,165,250,0.3);
            padding-left: 0.75rem;
            max-width: 400px;
        }

        /* PANEL */
        .panel {
            background: #111;
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 14px;
            overflow: hidden;
        }
        .panel-header {
            padding: 0.75rem 1.25rem;
            font-weight: 600;
            color: #fff;
            font-size: 0.85rem;
        }
        .rival-header { background: linear-gradient(135deg, #dc2626, #ef4444); }
        .ataque-header { background: linear-gradient(135deg, #d97706, #f59e0b); }
        .defensa-header { background: linear-gradient(135deg, #1e40af, #3b82f6); }
        .panel-title {
            padding: 0.75rem 1.25rem;
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #505050;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            background: rgba(0,0,0,0.2);
        }
        .panel-body { padding: 1.25rem; }

        /* STAT CARDS */
        .stat-card {
            background: #0a0a0a;
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 10px;
            padding: 0.85rem;
        }
        .stat-label {
            font-size: 0.68rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #505050;
            margin-bottom: 0.25rem;
        }
        .stat-value {
            font-size: 1.6rem;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 0.5rem;
        }
        .stat-value.danger { color: #f87171; }
        .stat-value.success { color: #4ade80; }
        .stat-bar {
            height: 3px;
            background: rgba(255,255,255,0.06);
            border-radius: 99px;
            overflow: hidden;
        }
        .stat-bar-fill {
            height: 100%;
            border-radius: 99px;
        }
        .stat-bar-fill.danger { background: #ef4444; }
        .stat-bar-fill.success { background: #22c55e; }

        /* TAGS Y LABELS */
        .section-label {
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #505050;
        }
        .tag-pill {
            display: inline-block;
            background: #1a1a1a;
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 20px;
            padding: 3px 12px;
            font-size: 0.8rem;
            color: #a0a09a;
        }
        .tag-pill.formacion {
            background: rgba(96,165,250,0.08);
            border-color: rgba(96,165,250,0.2);
            color: #60a5fa;
            font-weight: 700;
        }
        .forma-badge {
            width: 30px; height: 30px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 800;
        }
        .forma-badge.win { background: rgba(34,197,94,0.15); color: #4ade80; border: 1px solid rgba(74,222,128,0.25); }
        .forma-badge.draw { background: rgba(250,204,21,0.15); color: #facc15; border: 1px solid rgba(250,204,21,0.25); }
        .forma-badge.loss { background: rgba(239,68,68,0.15); color: #f87171; border: 1px solid rgba(248,113,113,0.25); }

        .item-row {
            font-size: 0.8rem;
            color: #808080;
            display: flex;
            align-items: flex-start;
            gap: 4px;
            padding: 4px 0;
        }
        .item-row.success i { color: #22c55e; }
        .item-row.danger i { color: #ef4444; }

        .divider {
            height: 1px;
            background: rgba(255,255,255,0.05);
        }

        /* FORMACION GRANDE */
        .formacion-grande {
            font-size: 1.8rem;
            font-weight: 800;
            color: #60a5fa;
            letter-spacing: 0.02em;
        }
        .estilo-texto {
            font-size: 0.9rem;
            color: #d0d0cb;
            line-height: 1.5;
        }

        /* RECOMENDACIONES */
        .recom-item {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            font-size: 0.8rem;
            color: #909090;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid rgba(255,255,255,0.04);
            line-height: 1.4;
        }
        .recom-item:last-child { border-bottom: none; }
        .recom-item.ia {
            color: #c4b5fd;
            background: rgba(139,92,246,0.05);
            border-radius: 8px;
            padding: 6px 8px;
            border: 1px solid rgba(139,92,246,0.12);
            margin-bottom: 6px !important;
        }
        .ia-tag {
            background: rgba(139,92,246,0.2);
            color: #a78bfa;
            border-radius: 4px;
            padding: 1px 6px;
            font-size: 0.65rem;
            font-weight: 800;
            letter-spacing: 0.05em;
            flex-shrink: 0;
            margin-top: 1px;
        }

        /* ALERTAS */
        .alertas-box {
            background: rgba(234,179,8,0.06);
            border: 1px solid rgba(234,179,8,0.2);
            border-radius: 12px;
            padding: 1rem 1.25rem;
        }
        .alertas-title {
            font-size: 0.8rem;
            font-weight: 700;
            color: #facc15;
            margin-bottom: 0.75rem;
        }
        .alerta-item {
            font-size: 0.8rem;
            color: #a0a09a;
            margin-bottom: 0.4rem;
            display: flex;
            align-items: flex-start;
            gap: 4px;
        }

        /* CANCHA */
        .cancha-ia {
            position: relative;
            width: 320px; height: 220px;
            background: repeating-linear-gradient(to bottom, #2d6a4f, #2d6a4f 20px, #1b4d3e 20px, #1b4d3e 40px);
            border: 3px solid #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 24px rgba(0,0,0,0.5);
        }
        .linea-media-ia {
            position: absolute; top: 50%; left: 0;
            width: 100%; height: 2px;
            background: rgba(255,255,255,0.7);
        }
        .circulo-ia {
            position: absolute; top: 50%; left: 50%;
            width: 50px; height: 50px;
            border: 2px solid rgba(255,255,255,0.7);
            border-radius: 50%;
            transform: translate(-50%, -50%);
        }
        .area-ia {
            position: absolute; left: 50%;
            width: 90px; height: 45px;
            border: 2px solid rgba(255,255,255,0.7);
            transform: translateX(-50%);
        }
        .area-sup-ia { top: 0; border-bottom: none; border-radius: 0 0 8px 8px; }
        .area-inf-ia { bottom: 0; border-top: none; border-radius: 8px 8px 0 0; }
        .jugador-ia {
            position: absolute;
            transform: translate(-50%, -50%);
            display: flex; flex-direction: column; align-items: center;
        }
        .dot-ia {
            width: 26px; height: 26px;
            border-radius: 50%;
            border: 2px solid rgba(255,255,255,0.9);
            display: flex; align-items: center; justify-content: center;
            font-size: 0.5rem; font-weight: 700; color: #fff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.4);
        }
        .dot-gk  { background: #f59e0b; }
        .dot-def { background: #1e40af; }
        .dot-mid { background: #16a34a; }
        .dot-att { background: #dc2626; }

        /* BOTÓN VOLVER */
        .btn-volver{background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.1);color:#a0a09a;border-radius:10px;padding:0.65rem 1.25rem;font-size:0.875rem;font-family:'DM Sans',sans-serif;cursor:pointer;display:inline-flex;align-items:center;gap:7px;text-decoration:none;transition:background 0.15s,color 0.15s;width:100%;justify-content:center;}
        .btn-volver:hover{background:rgba(30,64,175,0.15);border-color:rgba(96,165,250,0.2);color:#60a5fa;}
    </style>
    @endpush

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('statsChart').getContext('2d');
        new Chart(ctx, {
            type: 'radar',
            data: {
                labels: ['Goles a favor', 'Defensa', 'Posesión', 'Agresividad', 'Peligro'],
                datasets: [{
                    label: '{{ $rival->nombre }}',
                    data: [
                        Math.min({{ $recomendaciones['analisis_rival']['promedio_goles_a_favor'] }} * 20, 100),
                        Math.max(100 - {{ $recomendaciones['analisis_rival']['promedio_goles_en_contra'] }} * 20, 0),
                        60, 50,
                        Math.min({{ $recomendaciones['analisis_rival']['promedio_goles_a_favor'] }} * 15, 100),
                    ],
                    backgroundColor: 'rgba(220,38,38,0.15)',
                    borderColor: 'rgba(220,38,38,0.8)',
                    borderWidth: 2,
                    pointBackgroundColor: '#dc2626',
                    pointBorderColor: '#fff',
                    pointRadius: 4,
                }]
            },
            options: {
                scales: {
                    r: {
                        min: 0, max: 100,
                        ticks: { display: false },
                        grid: { color: 'rgba(255,255,255,0.06)' },
                        pointLabels: { color: '#606060', font: { size: 11 } },
                        angleLines: { color: 'rgba(255,255,255,0.05)' }
                    }
                },
                plugins: { legend: { display: false } }
            }
        });
    </script>
    @endpush

</x-entrenador-layout>