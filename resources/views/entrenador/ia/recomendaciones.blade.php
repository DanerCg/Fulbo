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

        <div class="row g-4">

            {{-- COLUMNA IZQUIERDA --}}
            <div class="col-lg-4">

                {{-- Análisis del rival --}}
                @if(isset($recomendaciones['analisis_rival']))
                @php $ar = $recomendaciones['analisis_rival']; @endphp
                <div class="rec-section mb-3">
                    <div class="rec-section-title" style="color:#f87171;">
                        <i class="bi bi-shield-x"></i> Análisis del Rival
                    </div>

                    @if(isset($ar['forma_reciente']))
                    <div style="margin-bottom:1rem;">
                        <div style="font-size:0.68rem;color:#606060;margin-bottom:6px;text-transform:uppercase;letter-spacing:0.08em;">Forma reciente</div>
                        <div style="display:flex;gap:5px;flex-wrap:wrap;">
                            @foreach(str_split($ar['forma_reciente']) as $r)
                            <span style="width:26px;height:26px;border-radius:6px;display:flex;align-items:center;justify-content:center;
                                font-size:0.7rem;font-weight:700;
                                background:{{ $r==='V'?'rgba(22,163,74,0.2)':($r==='E'?'rgba(234,179,8,0.2)':'rgba(220,38,38,0.2)') }};
                                border:1px solid {{ $r==='V'?'rgba(22,163,74,0.3)':($r==='E'?'rgba(234,179,8,0.3)':'rgba(220,38,38,0.3)') }};
                                color:{{ $r==='V'?'#4ade80':($r==='E'?'#fde047':'#f87171') }};">
                                {{ $r }}
                            </span>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    @foreach([
                        ['partidos_analizados','bi-calendar-check','Partidos analizados'],
                        ['victorias','bi-trophy','Victorias'],
                        ['empates','bi-dash-circle','Empates'],
                        ['derrotas','bi-x-circle','Derrotas'],
                        ['goles_a_favor','bi-bullseye','Goles a favor'],
                        ['goles_en_contra','bi-shield','Goles en contra'],
                        ['formacion_habitual','bi-grid-3x3-gap','Formación habitual'],
                    ] as [$key,$icon,$label])
                    @if(isset($ar[$key]))
                    <div style="display:flex;justify-content:space-between;align-items:center;
                                padding:0.55rem 0;border-bottom:1px solid rgba(255,255,255,0.04);">
                        <span style="font-size:0.75rem;color:#606060;display:flex;align-items:center;gap:6px;">
                            <i class="bi {{ $icon }}"></i>{{ $label }}
                        </span>
                        <span style="font-size:0.82rem;color:#f0f0eb;font-weight:600;">{{ $ar[$key] }}</span>
                    </div>
                    @endif
                    @endforeach
                </div>
                @endif

                {{-- Volver --}}
                <a href="{{ route('entrenador.ia.index') }}" class="btn-volver">
                    <i class="bi bi-arrow-left"></i> Nuevo análisis
                </a>
            </div>

            {{-- COLUMNA DERECHA --}}
            <div class="col-lg-8">

                {{-- Recomendaciones ofensivas --}}
                @if(isset($recomendaciones['recomendaciones_ofensivas']) && count($recomendaciones['recomendaciones_ofensivas']))
                <div class="rec-section mb-3">
                    <div class="rec-section-title" style="color:#60a5fa;">
                        <i class="bi bi-lightning-fill"></i> Recomendaciones Ofensivas
                    </div>
                    <div style="display:flex;flex-direction:column;gap:8px;">
                        @foreach($recomendaciones['recomendaciones_ofensivas'] as $rec)
                        <div class="rec-item ofensivo">
                            <i class="bi bi-arrow-right-circle-fill" style="color:#60a5fa;flex-shrink:0;"></i>
                            <span>{{ $rec }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Recomendaciones defensivas --}}
                @if(isset($recomendaciones['recomendaciones_defensivas']) && count($recomendaciones['recomendaciones_defensivas']))
                <div class="rec-section mb-3">
                    <div class="rec-section-title" style="color:#4ade80;">
                        <i class="bi bi-shield-fill"></i> Recomendaciones Defensivas
                    </div>
                    <div style="display:flex;flex-direction:column;gap:8px;">
                        @foreach($recomendaciones['recomendaciones_defensivas'] as $rec)
                        <div class="rec-item defensivo">
                            <i class="bi bi-shield-check" style="color:#4ade80;flex-shrink:0;"></i>
                            <span>{{ $rec }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Formación sugerida --}}
                @if(isset($recomendaciones['formacion_sugerida']))
                <div class="rec-section mb-3">
                    <div class="rec-section-title" style="color:#fde047;">
                        <i class="bi bi-grid-3x3-gap-fill"></i> Formación Sugerida
                    </div>
                    <div style="display:flex;align-items:center;gap:1rem;flex-wrap:wrap;">
                        <div style="font-family:'Bebas Neue',sans-serif;font-size:2.5rem;color:#fde047;letter-spacing:0.05em;">
                            {{ $recomendaciones['formacion_sugerida'] }}
                        </div>
                        @if(isset($recomendaciones['razon_formacion']))
                        <div style="font-size:0.85rem;color:#a0a09a;flex:1;">
                            {{ $recomendaciones['razon_formacion'] }}
                        </div>
                        @endif
                    </div>
                </div>
                @endif

                {{-- Puntos clave --}}
                @if(isset($recomendaciones['puntos_clave']) && count($recomendaciones['puntos_clave']))
                <div class="rec-section mb-3">
                    <div class="rec-section-title" style="color:#c084fc;">
                        <i class="bi bi-star-fill"></i> Puntos Clave
                    </div>
                    <div style="display:flex;flex-direction:column;gap:8px;">
                        @foreach($recomendaciones['puntos_clave'] as $punto)
                        <div class="rec-item clave">
                            <i class="bi bi-star-fill" style="color:#c084fc;flex-shrink:0;font-size:0.7rem;margin-top:3px;"></i>
                            <span>{{ $punto }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Confianza --}}
                @if(isset($recomendaciones['confianza']))
                <div class="rec-section">
                    <div class="rec-section-title">
                        <i class="bi bi-bar-chart-fill"></i> Nivel de Confianza
                    </div>
                    @php
                        $confianza = is_numeric($recomendaciones['confianza'])
                            ? $recomendaciones['confianza']
                            : intval($recomendaciones['confianza']);
                        $colorConf = $confianza >= 70 ? '#4ade80' : ($confianza >= 40 ? '#fde047' : '#f87171');
                    @endphp
                    <div style="display:flex;align-items:center;gap:1rem;">
                        <div style="flex:1;height:8px;background:rgba(255,255,255,0.08);border-radius:100px;overflow:hidden;">
                            <div style="height:100%;width:{{ min($confianza,100) }}%;background:{{ $colorConf }};border-radius:100px;transition:width 1s;"></div>
                        </div>
                        <span style="font-family:'Bebas Neue',sans-serif;font-size:1.4rem;color:{{ $colorConf }};">{{ $confianza }}%</span>
                    </div>
                    @if(isset($recomendaciones['advertencia']))
                    <div style="font-size:0.78rem;color:#f59e0b;margin-top:0.75rem;display:flex;align-items:flex-start;gap:6px;">
                        <i class="bi bi-exclamation-triangle-fill flex-shrink-0" style="margin-top:2px;"></i>
                        {{ $recomendaciones['advertencia'] }}
                    </div>
                    @endif
                </div>
                @endif

            </div>
        </div>
    </div>

    @push('styles')
    <style>
        .partido-header{background:#111;border:1px solid rgba(255,255,255,0.06);border-radius:14px;padding:1.5rem;display:flex;align-items:center;justify-content:space-between;gap:1rem;flex-wrap:wrap;}
        .partido-equipo{display:flex;align-items:center;gap:14px;flex:1;}
        .partido-logo{width:56px;height:56px;border-radius:50%;object-fit:cover;border:2px solid rgba(255,255,255,0.1);box-shadow:0 4px 12px rgba(0,0,0,0.3);}
        .partido-logo-placeholder{width:56px;height:56px;border-radius:50%;background:rgba(30,64,175,0.2);border:2px solid rgba(96,165,250,0.2);display:flex;align-items:center;justify-content:center;font-family:'Bebas Neue',sans-serif;font-size:1.1rem;color:#60a5fa;}
        .rec-section{background:#111;border:1px solid rgba(255,255,255,0.06);border-radius:14px;padding:1.25rem;}
        .rec-section-title{font-size:0.72rem;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;margin-bottom:1rem;display:flex;align-items:center;gap:7px;}
        .rec-item{display:flex;align-items:flex-start;gap:10px;padding:0.65rem 0.85rem;border-radius:8px;font-size:0.85rem;color:#a0a09a;line-height:1.5;}
        .rec-item.ofensivo{background:rgba(37,99,235,0.08);border:1px solid rgba(37,99,235,0.15);}
        .rec-item.defensivo{background:rgba(22,163,74,0.08);border:1px solid rgba(22,163,74,0.15);}
        .rec-item.clave{background:rgba(192,132,252,0.08);border:1px solid rgba(192,132,252,0.15);}
        .btn-volver{background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.1);color:#a0a09a;border-radius:10px;padding:0.65rem 1.25rem;font-size:0.875rem;font-family:'DM Sans',sans-serif;cursor:pointer;display:inline-flex;align-items:center;gap:7px;text-decoration:none;transition:background 0.15s,color 0.15s;width:100%;justify-content:center;}
        .btn-volver:hover{background:rgba(30,64,175,0.15);border-color:rgba(96,165,250,0.2);color:#60a5fa;}
    </style>
    @endpush

</x-entrenador-layout>