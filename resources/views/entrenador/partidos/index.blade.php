<x-entrenador-layout>
    <x-slot name="header">
        <h2 class="fw-bold text-white">
            <i class="bi bi-calendar-event-fill me-2"></i> Mis Partidos — {{ $equipo->nombre }}
        </h2>
    </x-slot>

    <div class="container-fluid">

        {{-- HEADER --}}
        <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
            <div>
                <div style="font-size:0.72rem;font-weight:600;letter-spacing:0.1em;text-transform:uppercase;color:#606060;">
                    Mi Equipo
                </div>
                <div style="font-size:1.05rem;font-weight:600;color:#f0f0eb;">
                    Historial de Partidos
                    <span style="background:rgba(255,255,255,0.07);border:1px solid rgba(255,255,255,0.1);
                                 color:#a0a09a;font-size:0.75rem;font-weight:400;
                                 padding:2px 10px;border-radius:100px;margin-left:8px;">
                        {{ $partidos->count() }} partidos
                    </span>
                </div>
            </div>

            {{-- Filtros estado --}}
            <div style="display:flex;gap:6px;flex-wrap:wrap;">
                <button onclick="filtrarEstado('')"   class="filtro-btn active" id="btn-todos">Todos</button>
                <button onclick="filtrarEstado('finalizado')" class="filtro-btn" id="btn-finalizado">Finalizados</button>
                <button onclick="filtrarEstado('pendiente')"  class="filtro-btn" id="btn-pendiente">Pendientes</button>
                <button onclick="filtrarEstado('en_curso')"   class="filtro-btn" id="btn-en_curso">En curso</button>
            </div>
        </div>

        @if($partidos->isEmpty())
            <div style="background:#111;border:1px solid rgba(255,255,255,0.06);border-radius:14px;
                        padding:3rem;text-align:center;">
                <i class="bi bi-calendar-x" style="font-size:2.5rem;color:#3a3a3a;display:block;margin-bottom:1rem;"></i>
                <div style="font-size:1rem;font-weight:600;color:#f0f0eb;margin-bottom:0.5rem;">Sin partidos registrados</div>
                <div style="font-size:0.85rem;color:#606060;">Tu equipo aún no tiene partidos en el sistema.</div>
            </div>
        @else

            {{-- ESTADÍSTICAS RÁPIDAS --}}
            @php
                /** @var \App\Models\Equipo $equipo */
                $finalizados = $partidos->where('estado_partido', 'finalizado');
                $ganados  = $finalizados->filter(fn($p) =>
                    ($p->equipo_local_id == $equipo->id && $p->marcador_local > $p->marcador_visitante) ||
                    ($p->equipo_visitante_id == $equipo->id && $p->marcador_visitante > $p->marcador_local)
                )->count();
                $empatados = $finalizados->filter(fn($p) =>
                    $p->marcador_local == $p->marcador_visitante
                )->count();
                $perdidos = $finalizados->count() - $ganados - $empatados;
            @endphp

            <div class="stats-grid mb-4">
                <div class="stat-card">
                    <div class="stat-icon" style="background:rgba(96,165,250,0.12);color:#60a5fa;">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                    <div>
                        <div class="stat-num">{{ $finalizados->count() }}</div>
                        <div class="stat-lbl">Jugados</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background:rgba(22,163,74,0.15);color:#4ade80;">
                        <i class="bi bi-trophy-fill"></i>
                    </div>
                    <div>
                        <div class="stat-num">{{ $ganados }}</div>
                        <div class="stat-lbl">Victorias</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background:rgba(234,179,8,0.15);color:#fde047;">
                        <i class="bi bi-dash-circle"></i>
                    </div>
                    <div>
                        <div class="stat-num">{{ $empatados }}</div>
                        <div class="stat-lbl">Empates</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background:rgba(220,38,38,0.15);color:#f87171;">
                        <i class="bi bi-x-circle"></i>
                    </div>
                    <div>
                        <div class="stat-num">{{ $perdidos }}</div>
                        <div class="stat-lbl">Derrotas</div>
                    </div>
                </div>
            </div>

            {{-- LISTA DE PARTIDOS --}}
            <div style="display:flex;flex-direction:column;gap:10px;" id="partidos-lista">
                @foreach($partidos as $partido)
                @php
                    $esLocal     = $partido->equipo_local_id == $equipo->id;
                    $rival       = $esLocal ? $partido->equipoVisitante : $partido->equipoLocal;
                    $golesEquipo = $esLocal ? $partido->marcador_local : $partido->marcador_visitante;
                    $golesRival  = $esLocal ? $partido->marcador_visitante : $partido->marcador_local;
                    $finalizado  = $partido->estado_partido === 'finalizado';

                    if ($finalizado) {
                        if ($golesEquipo > $golesRival)       $resultado = 'victoria';
                        elseif ($golesEquipo == $golesRival)  $resultado = 'empate';
                        else                                   $resultado = 'derrota';
                    } else {
                        $resultado = 'pendiente';
                    }

                    $colores = [
                        'victoria' => ['bg' => 'rgba(22,163,74,0.12)', 'border' => 'rgba(22,163,74,0.25)', 'color' => '#4ade80', 'label' => 'V'],
                        'empate'   => ['bg' => 'rgba(234,179,8,0.12)', 'border' => 'rgba(234,179,8,0.25)',  'color' => '#fde047', 'label' => 'E'],
                        'derrota'  => ['bg' => 'rgba(220,38,38,0.12)', 'border' => 'rgba(220,38,38,0.25)', 'color' => '#f87171', 'label' => 'D'],
                        'pendiente'=> ['bg' => 'rgba(255,255,255,0.04)', 'border'=> 'rgba(255,255,255,0.08)', 'color' => '#606060', 'label' => '—'],
                    ];
                    $c = $colores[$resultado];
                @endphp

                <div class="partido-card" data-estado="{{ $partido->estado_partido }}">
                    <div class="partido-inner">

                        {{-- Resultado badge --}}
                        <div class="resultado-badge"
                             style="background:{{ $c['bg'] }};border:1px solid {{ $c['border'] }};color:{{ $c['color'] }};">
                            {{ $c['label'] }}
                        </div>

                        {{-- Fecha y competición --}}
                        <div class="partido-meta">
                            <div style="font-size:0.82rem;font-weight:600;color:#f0f0eb;">
                                {{ $partido->fecha ? $partido->fecha->format('d/m/Y') : '—' }}
                            </div>
                            <div style="font-size:0.7rem;color:#606060;">
                                {{ $partido->competicion?->nombre ?? 'Sin competición' }}
                                @if($partido->fase)
                                    · {{ $partido->fase }}
                                @endif
                            </div>
                        </div>

                        {{-- Equipos y marcador --}}
                        <div class="partido-marcador">
                            {{-- Mi equipo --}}
                            <div class="equipo-lado" style="text-align:right;">
                                <div style="font-size:0.875rem;font-weight:600;color:#f0f0eb;">
                                    {{ $equipo->nombre }}
                                </div>
                                <div style="font-size:0.7rem;color:#60a5fa;">
                                    {{ $esLocal ? 'Local' : 'Visitante' }}
                                </div>
                            </div>

                            {{-- Marcador --}}
                            <div class="marcador-centro">
                                @if($finalizado)
                                    <span style="font-family:'Bebas Neue',sans-serif;font-size:1.6rem;color:#f0f0eb;line-height:1;">
                                        {{ $golesEquipo }}
                                    </span>
                                    <span style="color:#3a3a3a;font-size:1rem;margin:0 4px;">—</span>
                                    <span style="font-family:'Bebas Neue',sans-serif;font-size:1.6rem;color:#f0f0eb;line-height:1;">
                                        {{ $golesRival }}
                                    </span>
                                @elseif($partido->estado_partido === 'en_curso')
                                    <span style="background:rgba(220,38,38,0.15);border:1px solid rgba(220,38,38,0.3);
                                                 color:#f87171;font-size:0.65rem;font-weight:700;padding:3px 8px;border-radius:100px;">
                                        EN VIVO
                                    </span>
                                @else
                                    <span style="font-size:0.75rem;color:#606060;">
                                        {{ $partido->fecha ? $partido->fecha->format('H:i') : 'Por jugar' }}
                                    </span>
                                @endif
                            </div>

                            {{-- Rival --}}
                            <div class="equipo-lado">
                                <div style="font-size:0.875rem;font-weight:600;color:#f0f0eb;">
                                    {{ $rival?->nombre ?? '—' }}
                                </div>
                                <div style="font-size:0.7rem;color:#606060;">
                                    {{ $esLocal ? 'Visitante' : 'Local' }}
                                </div>
                            </div>
                        </div>

                        {{-- Estadio y estado --}}
                        <div class="partido-extra">
                            @if($partido->estadio)
                                <div style="font-size:0.72rem;color:#606060;">
                                    <i class="bi bi-geo-alt me-1"></i>{{ $partido->estadio }}
                                </div>
                            @endif
                            <span class="estado-pill estado-{{ $partido->estado_partido }}">
                                {{ ucfirst(str_replace('_', ' ', $partido->estado_partido ?? 'pendiente')) }}
                            </span>
                        </div>

                    </div>

                    {{-- Notas si hay --}}
                    @if($partido->notas)
                        <div style="padding:0.6rem 1.25rem;border-top:1px solid rgba(255,255,255,0.04);
                                    font-size:0.75rem;color:#606060;">
                            <i class="bi bi-chat-left-text me-1"></i>{{ $partido->notas }}
                        </div>
                    @endif
                </div>
                @endforeach
            </div>

        @endif
    </div>

    @push('styles')
    <style>
        .stats-grid { display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:12px; }
        .stat-card { background:#111;border:1px solid rgba(255,255,255,0.06);border-radius:12px;
            padding:1.1rem;display:flex;align-items:center;gap:1rem; }
        .stat-icon { width:42px;height:42px;border-radius:10px;display:flex;align-items:center;
            justify-content:center;font-size:1.1rem;flex-shrink:0; }
        .stat-num { font-family:'Bebas Neue',sans-serif;font-size:1.7rem;color:#f0f0eb;line-height:1; }
        .stat-lbl { font-size:0.75rem;color:#a0a09a;margin-top:2px; }

        .filtro-btn { background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.08);
            color:#a0a09a;border-radius:8px;padding:0.35rem 0.85rem;font-size:0.78rem;
            font-family:'DM Sans',sans-serif;cursor:pointer;transition:background 0.15s,border-color 0.15s,color 0.15s; }
        .filtro-btn:hover,.filtro-btn.active { background:rgba(30,64,175,0.2);border-color:rgba(96,165,250,0.3);color:#60a5fa; }

        .partido-card { background:#111;border:1px solid rgba(255,255,255,0.06);border-radius:12px;overflow:hidden;
            transition:border-color 0.15s,transform 0.1s; }
        .partido-card:hover { border-color:rgba(96,165,250,0.15);transform:translateY(-1px); }
        .partido-inner { display:flex;align-items:center;gap:1rem;padding:1rem 1.25rem;flex-wrap:wrap; }

        .resultado-badge { width:36px;height:36px;border-radius:8px;display:flex;align-items:center;
            justify-content:center;font-size:0.8rem;font-weight:700;flex-shrink:0; }

        .partido-meta { min-width:130px;flex-shrink:0; }

        .partido-marcador { display:flex;align-items:center;gap:0.75rem;flex:1;justify-content:center; }
        .equipo-lado { flex:1; }
        .marcador-centro { display:flex;align-items:center;text-align:center;flex-shrink:0; }

        .partido-extra { display:flex;flex-direction:column;align-items:flex-end;gap:4px;flex-shrink:0; }

        .estado-pill { font-size:0.65rem;font-weight:600;padding:2px 8px;border-radius:100px; }
        .estado-finalizado { background:rgba(22,163,74,0.12);border:1px solid rgba(22,163,74,0.25);color:#4ade80; }
        .estado-pendiente  { background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.1);color:#606060; }
        .estado-en_curso   { background:rgba(220,38,38,0.12);border:1px solid rgba(220,38,38,0.25);color:#f87171; }
    </style>
    @endpush

    @push('scripts')
    <script>
        function filtrarEstado(estado) {
            document.querySelectorAll('.filtro-btn').forEach(b => b.classList.remove('active'));
            const id = estado === '' ? 'btn-todos' : 'btn-' + estado;
            document.getElementById(id)?.classList.add('active');

            document.querySelectorAll('.partido-card').forEach(card => {
                const e = card.getAttribute('data-estado') || 'pendiente';
                card.style.display = (estado === '' || e === estado) ? 'block' : 'none';
            });
        }
    </script>
    @endpush

</x-entrenador-layout>