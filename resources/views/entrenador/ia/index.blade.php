<x-entrenador-layout>

    <x-slot name="header">
        <h2 class="fw-bold text-white">
            <i class="bi bi-cpu-fill me-2"></i> Recomendaciones IA
        </h2>
    </x-slot>

    <div class="container-fluid">

        @if(session('error'))
            <div class="alert alert-dismissible fade show border-0 mb-4"
                 style="background:rgba(220,38,38,0.15);border-left:3px solid #dc2626 !important;color:#fca5a5;">
                <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" style="filter:invert(1);opacity:0.5;"></button>
            </div>
        @endif

        <div class="row g-4">

            {{-- FORMULARIO --}}
            <div class="col-lg-7">
                <div class="form-section">
                    <div class="form-section-title">
                        <i class="bi bi-search"></i> Analizar próximo partido
                    </div>

                    @if(!$miEquipo)
                        <div style="text-align:center;padding:2rem 0;color:#606060;">
                            <i class="bi bi-exclamation-triangle" style="font-size:2rem;display:block;margin-bottom:0.75rem;color:#f59e0b;"></i>
                            <div style="font-size:0.9rem;">No tienes un equipo asignado en el sistema de IA.</div>
                        </div>
                    @elseif(!$miEquipo->tacticas_ia_id)
                        <div style="text-align:center;padding:2rem 0;color:#606060;">
                            <i class="bi bi-link-45deg" style="font-size:2rem;display:block;margin-bottom:0.75rem;color:#f59e0b;"></i>
                            <div style="font-size:0.9rem;">Tu equipo <strong style="color:#f0f0eb;">{{ $miEquipo->nombre }}</strong> no está vinculado al sistema de IA.</div>
                            <div style="font-size:0.8rem;margin-top:0.5rem;">Contacta al administrador para vincularlo.</div>
                        </div>
                    @else
                        {{-- Mi equipo fijo --}}
                        <div style="background:rgba(30,64,175,0.1);border:1px solid rgba(30,64,175,0.25);border-radius:10px;
                                    padding:0.85rem 1rem;display:flex;align-items:center;gap:12px;margin-bottom:1.25rem;">
                            @if($miEquipo->logo)
                                <img src="{{ asset('storage/'.$miEquipo->logo) }}"
                                     style="width:40px;height:40px;border-radius:50%;object-fit:cover;border:2px solid rgba(96,165,250,0.3);">
                            @else
                                <div style="width:40px;height:40px;border-radius:50%;background:rgba(30,64,175,0.3);
                                            display:flex;align-items:center;justify-content:center;
                                            font-size:0.85rem;font-weight:700;color:#60a5fa;">
                                    {{ substr($miEquipo->nombre, 0, 2) }}
                                </div>
                            @endif
                            <div>
                                <div style="font-size:0.7rem;color:#60a5fa;font-weight:600;letter-spacing:0.08em;text-transform:uppercase;">Mi equipo</div>
                                <div style="font-size:0.95rem;font-weight:700;color:#f0f0eb;">{{ $miEquipo->nombre }}</div>
                            </div>
                            <div style="margin-left:auto;">
                                <span style="background:rgba(22,163,74,0.15);border:1px solid rgba(22,163,74,0.25);
                                             color:#4ade80;font-size:0.65rem;font-weight:700;padding:3px 8px;border-radius:100px;">
                                    Vinculado ✓
                                </span>
                            </div>
                        </div>

                        <form action="{{ route('entrenador.ia.recomendaciones') }}" method="POST">
                            @csrf
                            <input type="hidden" name="mi_equipo_id" value="{{ $miEquipo->id }}">

                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label-custom">
                                        <i class="bi bi-shield-x me-1" style="color:#f87171;"></i> Equipo rival
                                    </label>
                                    <select name="rival_id" class="form-input-custom" required>
                                        <option value="">— Selecciona el rival —</option>
                                        @foreach($equipos as $equipo)
                                            @if($equipo->id !== $miEquipo->id)
                                                <option value="{{ $equipo->id }}">{{ $equipo->nombre }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label-custom">
                                        <i class="bi bi-clock-history me-1"></i> Partidos a analizar
                                    </label>
                                    <select name="ultimos_n" class="form-input-custom">
                                        <option value="5">Últimos 5 partidos</option>
                                        <option value="8">Últimos 8 partidos</option>
                                        <option value="10" selected>Últimos 10 partidos</option>
                                        <option value="15">Últimos 15 partidos</option>
                                    </select>
                                </div>
                            </div>

                            <button type="submit" class="btn-analizar mt-4">
                                <i class="bi bi-cpu-fill"></i> Generar Recomendaciones
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            {{-- PANEL INFO --}}
            <div class="col-lg-5">

                <div class="form-section mb-3">
                    <div class="form-section-title">
                        <i class="bi bi-activity"></i> Estado del motor
                    </div>
                    <div style="display:flex;align-items:center;gap:10px;margin-bottom:1rem;">
                        <div class="dot-pulse"></div>
                        <div>
                            <div style="font-size:0.85rem;font-weight:600;color:#f0f0eb;">Activo y listo</div>
                            <div style="font-size:0.72rem;color:#606060;">http://127.0.0.1:8001</div>
                        </div>
                    </div>
                    <div style="display:flex;gap:8px;">
                        <div class="stat-mini">
                            <div class="stat-mini-num">{{ $equipos->count() }}</div>
                            <div class="stat-mini-lbl">Equipos</div>
                        </div>
                        <div class="stat-mini">
                            <div class="stat-mini-num">500+</div>
                            <div class="stat-mini-lbl">Partidos</div>
                        </div>
                        <div class="stat-mini">
                            <div class="stat-mini-num">IA</div>
                            <div class="stat-mini-lbl">Activa</div>
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <div class="form-section-title">
                        <i class="bi bi-lightbulb"></i> ¿Qué analiza la IA?
                    </div>
                    <div style="display:flex;flex-direction:column;gap:8px;">
                        @foreach([
                            ['bi-graph-up-arrow','#60a5fa','Forma reciente del rival'],
                            ['bi-bullseye','#f87171','Capacidad goleadora y debilidades'],
                            ['bi-grid-3x3-gap','#4ade80','Formación habitual del rival'],
                            ['bi-lightning-fill','#fde047','Recomendaciones de ataque y defensa'],
                            ['bi-shield-check','#c084fc','Formación sugerida para contrarrestar'],
                        ] as [$icon,$color,$text])
                        <div style="display:flex;align-items:flex-start;gap:10px;">
                            <i class="bi {{ $icon }}" style="color:{{ $color }};font-size:0.85rem;margin-top:2px;flex-shrink:0;"></i>
                            <span style="font-size:0.8rem;color:#a0a09a;line-height:1.5;">{{ $text }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>
    </div>

    @push('styles')
    <style>
        .form-section{background:#111;border:1px solid rgba(255,255,255,0.06);border-radius:14px;padding:1.25rem;}
        .form-section-title{font-size:0.72rem;font-weight:600;letter-spacing:0.1em;text-transform:uppercase;color:#606060;margin-bottom:1rem;display:flex;align-items:center;gap:6px;}
        .form-section-title i{color:#3a3a3a;}
        .form-label-custom{display:block;font-size:0.78rem;font-weight:500;color:#a0a09a;margin-bottom:5px;}
        .form-input-custom{width:100%;background:#1a1a1a;border:1px solid rgba(255,255,255,0.1);border-radius:8px;color:#f0f0eb;font-size:0.875rem;font-family:'DM Sans',sans-serif;padding:0.5rem 0.85rem;transition:border-color 0.15s;-webkit-appearance:none;}
        .form-input-custom:focus{outline:none;border-color:#1e40af;box-shadow:0 0 0 3px rgba(30,64,175,0.2);}
        .form-input-custom option{background:#1a1a1a;color:#f0f0eb;}
        .btn-analizar{background:linear-gradient(135deg,#1e40af,#2563eb);border:none;color:#fff;border-radius:10px;padding:0.85rem 2rem;font-size:0.95rem;font-weight:600;width:100%;font-family:'DM Sans',sans-serif;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;gap:8px;transition:opacity 0.15s,transform 0.1s;box-shadow:0 4px 16px rgba(30,64,175,0.3);}
        .btn-analizar:hover{opacity:0.9;transform:translateY(-1px);}
        .dot-pulse{width:10px;height:10px;border-radius:50%;background:#23a352;flex-shrink:0;box-shadow:0 0 0 3px rgba(35,163,82,0.2);animation:pulse 2s infinite;}
        @keyframes pulse{0%,100%{box-shadow:0 0 0 3px rgba(35,163,82,0.2);}50%{box-shadow:0 0 0 6px rgba(35,163,82,0.08);}}
        .stat-mini{flex:1;background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.06);border-radius:10px;padding:0.75rem;text-align:center;}
        .stat-mini-num{font-family:'Bebas Neue',sans-serif;font-size:1.4rem;color:#60a5fa;line-height:1;}
        .stat-mini-lbl{font-size:0.68rem;color:#606060;margin-top:2px;}
    </style>
    @endpush

</x-entrenador-layout>