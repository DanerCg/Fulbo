<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h2 class="fw-bold text-white mb-0">
                <i class="bi bi-clipboard-data me-2"></i>
                {{ $miEquipo->nombre }} vs {{ $rival->nombre }}
            </h2>
            <a href="{{ route('tacticas.index') }}" class="btn-cancelar-header">
                <i class="bi bi-arrow-left me-1"></i> Volver
            </a>
        </div>
    </x-slot>

    <div class="container-fluid py-4">

        {{-- CABECERA DE CONFIANZA --}}
        <div class="info-card mb-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <span class="text-muted small">Análisis basado en los últimos</span>
                    <span class="badge" style="background:#2e7d32; color:#fff; margin-left:5px;">{{ $recomendaciones['partidos_analizados'] }} partidos</span>
                    <span class="text-muted small ms-1">del rival</span>
                </div>
                <div>
                    <span class="text-muted small">Confianza del modelo:</span>
                    @php $confianza = $recomendaciones['confianza'] * 100; @endphp
                    <span class="badge ms-1 {{ $confianza >= 75 ? 'bg-success' : ($confianza >= 60 ? 'bg-warning text-dark' : 'bg-secondary') }}">
                        {{ $confianza }}%
                    </span>
                </div>
            </div>
        </div>

        <div class="row g-4">

            {{-- COLUMNA IZQUIERDA: ANÁLISIS DEL RIVAL --}}
            <div class="col-lg-5">

                {{-- Análisis general --}}
                <div class="form-section mb-4">
                    <div class="form-section-header" style="background: linear-gradient(135deg, #dc2626, #ef4444);">
                        <h5 class="mb-0 text-white fw-bold">
                            <i class="bi bi-bar-chart-fill me-1"></i> Análisis de {{ $rival->nombre }}
                        </h5>
                    </div>
                    <div class="form-section-body">

                        {{-- Forma reciente --}}
                        <div class="mb-3">
                            <span class="form-label-custom">Forma reciente</span>
                            <div>
                                @foreach(str_split($recomendaciones['analisis_rival']['forma_reciente']) as $r)
                                    <span class="badge rounded-pill me-1 {{ $r == 'W' ? 'bg-success' : ($r == 'D' ? 'bg-warning text-dark' : 'bg-danger') }}">
                                        {{ $r == 'W' ? 'G' : ($r == 'D' ? 'E' : 'P') }}
                                    </span>
                                @endforeach
                            </div>
                        </div>

                        {{-- Stats numéricos --}}
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <div class="stats-box">
                                    <div class="stats-label">Goles a favor</div>
                                    <div class="stats-value" style="color:#f87171;">{{ $recomendaciones['analisis_rival']['promedio_goles_a_favor'] }}</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="stats-box">
                                    <div class="stats-label">Goles en contra</div>
                                    <div class="stats-value" style="color:#4ade80;">{{ $recomendaciones['analisis_rival']['promedio_goles_en_contra'] }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <span class="form-label-custom">Tendencia</span>
                            <span class="badge" style="background:#2e2e2e; color:#a0a09a;">{{ ucfirst($recomendaciones['analisis_rival']['tendencia']) }}</span>
                        </div>

                        <div class="mb-3">
                            <span class="form-label-custom">Formación habitual</span>
                            <span class="badge" style="background:#2e2e2e; color:#f0f0eb;">{{ $recomendaciones['analisis_rival']['formacion_habitual'] ?? 'Sin datos' }}</span>
                        </div>

                        <hr class="my-3" style="border-color:rgba(255,255,255,0.06);">

                        <div class="mb-3">
                            <span class="form-label-custom"><i class="bi bi-check-circle-fill text-success me-1"></i> Fortalezas</span>
                            @foreach($recomendaciones['analisis_rival']['fortalezas'] as $f)
                                <div class="d-flex align-items-start mb-1">
                                    <i class="bi bi-chevron-right text-success me-1 mt-1 small"></i>
                                    <span class="small" style="color:#a0a09a;">{{ $f }}</span>
                                </div>
                            @endforeach
                        </div>

                        <div>
                            <span class="form-label-custom"><i class="bi bi-x-circle-fill text-danger me-1"></i> Debilidades</span>
                            @foreach($recomendaciones['analisis_rival']['debilidades'] as $d)
                                <div class="d-flex align-items-start mb-1">
                                    <i class="bi bi-chevron-right text-danger me-1 mt-1 small"></i>
                                    <span class="small" style="color:#a0a09a;">{{ $d }}</span>
                                </div>
                            @endforeach
                        </div>

                    </div>
                </div>

                {{-- GRÁFICO RADAR --}}
                <div class="form-section">
                    <div class="form-section-title">
                        <i class="bi bi-graph-up"></i> Estadísticas visuales del rival
                    </div>
                    <div class="form-section-body">
                        <canvas id="statsChart" height="220"></canvas>
                    </div>
                </div>

            </div>

            {{-- COLUMNA DERECHA: RECOMENDACIONES + CANCHA --}}
            <div class="col-lg-7">

                {{-- Estilo y formación --}}
                <div class="row g-3 mb-4">
                    <div class="col-md-7">
                        <div class="info-card h-100">
                            <div class="info-card-header">
                                <i class="bi bi-controller me-1"></i> Estilo de juego
                            </div>
                            <div class="info-card-body">
                                <div class="fw-semibold" style="color:#f0f0eb;">{{ $recomendaciones['recomendaciones']['estilo'] }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="info-card h-100 text-center">
                            <div class="info-card-header">
                                <i class="bi bi-grid-3x3-gap me-1"></i> Formación sugerida
                            </div>
                            <div class="info-card-body">
                                <div class="fw-bold" style="color:#60a5fa; font-size:1.2rem;">{{ $recomendaciones['recomendaciones']['formacion_sugerida'] }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- DIAGRAMA DE CANCHA --}}
                @php
                    $formacion = explode(' ', $recomendaciones['recomendaciones']['formacion_sugerida'])[0];
                    $partes = explode('-', $formacion);
                @endphp
                <div class="form-section mb-4">
                    <div class="form-section-title">
                        <i class="bi bi-grid-3x3-gap-fill"></i> Diagrama de formación sugerida: {{ $formacion }}
                    </div>
                    <div class="d-flex justify-content-center py-2">
                        <div class="cancha-ia">
                            <div class="linea-media-ia"></div>
                            <div class="circulo-ia"></div>
                            <div class="area-ia area-sup-ia"></div>
                            <div class="area-ia area-inf-ia"></div>

                            {{-- Portero --}}
                            <div class="jugador-ia" style="left:50%; top:88%;">
                                <div class="dot-ia dot-gk">GK</div>
                            </div>

                            {{-- Líneas de jugadores --}}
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
                                    @php
                                        $left = $n > 1 ? 10 + ($j * (80 / ($n - 1))) : 50;
                                    @endphp
                                    <div class="jugador-ia" style="left:{{ $left }}%; top:{{ $top }}%;">
                                        <div class="dot-ia {{ $color }}"></div>
                                    </div>
                                @endfor
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- ATAQUE Y DEFENSA en tarjetas separadas --}}
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="info-card h-100">
                            <div class="info-card-header" style="background: linear-gradient(135deg, #d97706, #f59e0b);">
                                <i class="bi bi-lightning-fill me-1"></i> Ataque
                            </div>
                            <div class="info-card-body">
                                @foreach($recomendaciones['recomendaciones']['ataque'] as $a)
                                    <div class="d-flex align-items-start mb-2 pb-2" style="border-bottom:1px solid rgba(255,255,255,0.05);">
                                        <i class="bi bi-arrow-right-circle-fill text-warning me-2 mt-1"></i>
                                        <span class="small" style="color:#a0a09a;">{{ $a }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-card h-100">
                            <div class="info-card-header" style="background: linear-gradient(135deg, #1e40af, #3b82f6);">
                                <i class="bi bi-shield-fill me-1"></i> Defensa
                            </div>
                            <div class="info-card-body">
                                @foreach($recomendaciones['recomendaciones']['defensa'] as $d)
                                    <div class="d-flex align-items-start mb-2 pb-2" style="border-bottom:1px solid rgba(255,255,255,0.05);">
                                        <i class="bi bi-shield-check text-primary me-2 mt-1"></i>
                                        <span class="small" style="color:#a0a09a;">{{ $d }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ALERTAS --}}
                @if(!empty($recomendaciones['recomendaciones']['alertas']) && $recomendaciones['recomendaciones']['alertas'][0] !== 'Sin alertas especiales detectadas')
                <div class="alert-custom alert-warning">
                    <h6 class="fw-bold mb-2"><i class="bi bi-exclamation-triangle-fill me-1"></i> Alertas</h6>
                    @foreach($recomendaciones['recomendaciones']['alertas'] as $alerta)
                        <div class="d-flex align-items-start mb-1">
                            <i class="bi bi-chevron-right me-1 mt-1 small"></i>
                            <span class="small">{{ $alerta }}</span>
                        </div>
                    @endforeach
                </div>
                @endif

            </div>
        </div>

    </div>

    @push('styles')
    <style>
        /* ========== ESTILOS UNIFICADOS (oscuro) ========== */
        .info-card {
            background: #1e1e1e;
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 14px;
            overflow: hidden;
        }
        .info-card-header {
            padding: 0.75rem 1.25rem;
            background: rgba(255,255,255,0.03);
            border-bottom: 1px solid rgba(255,255,255,0.06);
            font-size: 0.78rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #a0a09a;
        }
        .info-card-body {
            padding: 1.25rem;
        }
        .stats-box {
            background: #111;
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 10px;
            padding: 0.75rem;
            text-align: center;
        }
        .stats-label {
            font-size: 0.7rem;
            color: #606060;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.25rem;
        }
        .stats-value {
            font-size: 1.5rem;
            font-weight: 700;
            line-height: 1.2;
        }

        .form-section {
            background: #111;
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 14px;
            overflow: hidden;
        }
        .form-section-header {
            padding: 0.75rem 1.25rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .form-section-body {
            padding: 1.25rem;
        }
        .form-section-title {
            padding: 0.85rem 1.25rem;
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #606060;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            background: rgba(0,0,0,0.2);
        }
        .form-label-custom {
            display: block;
            font-size: 0.72rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #606060;
            margin-bottom: 0.5rem;
        }

        .btn-cancelar-header {
            background: rgba(220,38,38,0.1);
            border: 1px solid rgba(220,38,38,0.25);
            color: #f87171;
            border-radius: 8px;
            padding: 0.4rem 1rem;
            font-size: 0.875rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: background 0.15s;
        }
        .btn-cancelar-header:hover { background: rgba(220,38,38,0.2); color: #f87171; }

        .alert-custom {
            border-radius: 12px;
            padding: 1rem 1.25rem;
            border-left: 3px solid;
        }
        .alert-warning {
            background: rgba(234,179,8,0.1);
            border-left-color: #fde047;
            color: #a0a09a;
        }

        /* ========== CANCHA (mantenida, con colores ajustados) ========== */
        .cancha-ia {
            position: relative;
            width: 320px;
            height: 220px;
            background: repeating-linear-gradient(to bottom, #2d6a4f, #2d6a4f 20px, #1b4d3e 20px, #1b4d3e 40px);
            border: 3px solid #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0,0,0,0.4);
        }
        .linea-media-ia {
            position: absolute;
            top: 50%; left: 0;
            width: 100%; height: 2px;
            background: rgba(255,255,255,0.8);
        }
        .circulo-ia {
            position: absolute;
            top: 50%; left: 50%;
            width: 50px; height: 50px;
            border: 2px solid rgba(255,255,255,0.8);
            border-radius: 50%;
            transform: translate(-50%, -50%);
        }
        .area-ia {
            position: absolute;
            left: 50%;
            width: 90px; height: 45px;
            border: 2px solid rgba(255,255,255,0.8);
            transform: translateX(-50%);
        }
        .area-sup-ia { top: 0; border-bottom: none; border-radius: 0 0 8px 8px; }
        .area-inf-ia { bottom: 0; border-top: none; border-radius: 8px 8px 0 0; }
        .jugador-ia {
            position: absolute;
            transform: translate(-50%, -50%);
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .dot-ia {
            width: 26px; height: 26px;
            border-radius: 50%;
            border: 2px solid #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.5rem;
            font-weight: 700;
            color: #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }
        .dot-gk  { background: #f59e0b; }
        .dot-def { background: #1e40af; }
        .dot-mid { background: #16a34a; }
        .dot-att { background: #dc2626; }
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
                        60,
                        50,
                        Math.min({{ $recomendaciones['analisis_rival']['promedio_goles_a_favor'] }} * 15, 100),
                    ],
                    backgroundColor: 'rgba(220, 38, 38, 0.2)',
                    borderColor: 'rgba(220, 38, 38, 0.8)',
                    borderWidth: 2,
                    pointBackgroundColor: '#dc2626',
                }]
            },
            options: {
                scales: {
                    r: {
                        min: 0, max: 100,
                        ticks: { display: false, color: '#a0a09a' },
                        grid: { color: 'rgba(160,160,154,0.2)' },
                        pointLabels: { font: { size: 11, color: '#a0a09a' } }
                    }
                },
                plugins: { legend: { display: false } }
            }
        });
    </script>
    @endpush
</x-app-layout>