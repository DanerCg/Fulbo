<x-app-layout>

    <x-slot name="header">
        <h2 class="fw-bold text-white">
            <i class="bi bi-diagram-3-fill me-2"></i> Tácticas Predefinidas
        </h2>
    </x-slot>

    @php
        $mapLineaDef = [
            1 => 'Muy retrasada',
            2 => 'Retrasada',
            3 => 'Neutral',
            4 => 'Adelantada',
            5 => 'Muy adelantada',
        ];
    @endphp

    <div class="container-fluid">

        {{-- ALERTA --}}
        @if(session('success'))
            <div class="alert alert-dismissible fade show border-0 mb-4"
                 style="background:rgba(22,163,74,0.15);border-left:3px solid #16a34a !important;color:#86efac;">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" style="filter:invert(1);opacity:0.5;"></button>
            </div>
        @endif

        {{-- HEADER --}}
        <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
            <div>
                <div style="font-size:0.72rem;font-weight:600;letter-spacing:0.1em;text-transform:uppercase;color:#606060;">
                    Tácticas & Estrategia
                </div>
                <div style="font-size:1.05rem;font-weight:600;color:#f0f0eb;">
                    Tácticas Predefinidas
                    <span style="background:rgba(255,255,255,0.07);border:1px solid rgba(255,255,255,0.1);
                                 color:#a0a09a;font-size:0.75rem;font-weight:400;
                                 padding:2px 10px;border-radius:100px;margin-left:8px;">
                        {{ $tacticas->count() }} registros
                    </span>
                </div>
            </div>
            <a href="{{ route('tacticas-predefinidas.create') }}" class="btn-nuevo">
                <i class="bi bi-plus-lg"></i> Nueva Táctica
            </a>
        </div>

        {{-- TABLA --}}
        <div class="tabla-card">
            <table class="tabla-moderna">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Táctica</th>
                        <th>Equipo</th>
                        <th>Alineación</th>
                        <th>Estilo Ofensivo</th>
                        <th>Estilo Defensivo</th>
                        <th style="text-align:center;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tacticas as $tactica)
                        @php
                            $nivelLinea = $tactica->linea_defensiva ?? 3;
                            $lineaTxt   = $mapLineaDef[$nivelLinea] ?? 'Neutral';
                            $roles      = $tactica->rolesBalonParado->keyBy('tipo_rol');
                            $rolFaltas          = $roles['faltas']          ?? null;
                            $rolPenales         = $roles['penales']         ?? null;
                            $rolCornerDerecho   = $roles['corner_derecho']  ?? null;
                            $rolCornerIzquierdo = $roles['corner_izquierdo']?? null;
                            $posiciones = [];
                            if ($tactica->posiciones) {
                                $posiciones = is_array($tactica->posiciones)
                                    ? $tactica->posiciones
                                    : (json_decode($tactica->posiciones, true) ?? []);
                            }
                            $jugadoresEquipo = $tactica->equipo
                                ? $tactica->equipo->jugadores()->with('tipo')->get()
                                : collect();
                        @endphp

                        <tr>
                            <td style="color:#606060;font-size:0.8rem;">{{ $tactica->id }}</td>

                            {{-- Nombre + descripción --}}
                            <td>
                                <div style="font-weight:600;color:#f0f0eb;">{{ $tactica->nombre }}</div>
                                @if($tactica->descripcion)
                                    <div style="font-size:0.75rem;color:#606060;margin-top:2px;">
                                        {{ Str::limit($tactica->descripcion, 55) }}
                                    </div>
                                @endif
                            </td>

                            {{-- Equipo con logo --}}
                            <td>
                                <div style="display:flex;align-items:center;gap:8px;">
                                    @if($tactica->equipo?->logo)
                                        <img src="{{ asset('storage/'.$tactica->equipo->logo) }}"
                                             style="width:22px;height:22px;border-radius:50%;object-fit:cover;border:1px solid rgba(255,255,255,0.1);">
                                    @endif
                                    <span style="font-size:0.875rem;color:#a0a09a;">
                                        {{ $tactica->equipo->nombre ?? '—' }}
                                    </span>
                                </div>
                            </td>

                            {{-- Alineación --}}
                            <td>
                                <span class="pill-badge">{{ $tactica->alineacion->nombre ?? '—' }}</span>
                            </td>

                            {{-- Estilo ofensivo --}}
                            <td>
                                <span class="pill-badge ofensivo">{{ $tactica->estiloOfensivo->nombre ?? '—' }}</span>
                            </td>

                            {{-- Estilo defensivo --}}
                            <td>
                                <span class="pill-badge defensivo">{{ $tactica->estiloDefensivo->nombre ?? '—' }}</span>
                            </td>

                            {{-- Acciones --}}
                            <td style="text-align:center;">
                                <div style="display:flex;align-items:center;justify-content:center;gap:6px;">
                                    <button class="accion-btn info" title="Ver táctica"
                                            data-bs-toggle="modal" data-bs-target="#modalShow{{ $tactica->id }}">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <a href="{{ route('tacticas-predefinidas.edit', $tactica->id) }}"
                                       class="accion-btn warning" title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('tacticas-predefinidas.destroy', $tactica->id) }}"
                                          method="POST" class="d-inline delete-form">
                                        @csrf @method('DELETE')
                                        <button type="button" class="accion-btn danger delete-btn" title="Eliminar">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        {{-- ══════════════════════════════════════
                             MODAL SHOW
                        ══════════════════════════════════════ --}}
                        <div class="modal fade" id="modalShow{{ $tactica->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-xl modal-dialog-centered">
                                <div class="modal-content modal-dark">

                                    {{-- Header --}}
                                    <div class="modal-header-custom"
                                         style="background:linear-gradient(135deg,rgba(26,122,60,0.15),rgba(26,122,60,0.05));border-bottom-color:rgba(26,122,60,0.2);">
                                        <div style="display:flex;align-items:center;gap:12px;">
                                            <div style="width:40px;height:40px;background:rgba(26,122,60,0.2);border:1px solid rgba(26,122,60,0.3);
                                                        border-radius:10px;display:flex;align-items:center;justify-content:center;color:#23a352;font-size:1.1rem;">
                                                <i class="bi bi-diagram-3-fill"></i>
                                            </div>
                                            <div>
                                                <div style="font-weight:700;font-size:1rem;color:#f0f0eb;">{{ $tactica->nombre }}</div>
                                                @if($tactica->descripcion)
                                                    <div style="font-size:0.75rem;color:#606060;">{{ $tactica->descripcion }}</div>
                                                @endif
                                            </div>
                                        </div>
                                        <button type="button" class="modal-close-btn" data-bs-dismiss="modal">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </div>

                                    {{-- Body --}}
                                    <div class="modal-body" style="padding:1.5rem;background:#161616;">
                                        <div class="row g-4">

                                            {{-- Columna izquierda: info --}}
                                            <div class="col-md-4">
                                                <div style="background:#1a1a1a;border:1px solid rgba(255,255,255,0.06);border-radius:12px;padding:1.25rem;height:100%;">

                                                    <div style="font-size:0.67rem;font-weight:600;letter-spacing:0.1em;text-transform:uppercase;color:#606060;margin-bottom:1rem;">
                                                        Información general
                                                    </div>

                                                    {{-- Equipo --}}
                                                    <div class="modal-info-row">
                                                        <span class="modal-info-lbl">Equipo</span>
                                                        <div style="display:flex;align-items:center;gap:7px;">
                                                            @if($tactica->equipo?->logo)
                                                                <img src="{{ asset('storage/'.$tactica->equipo->logo) }}"
                                                                     style="width:20px;height:20px;border-radius:50%;object-fit:cover;">
                                                            @endif
                                                            <span class="modal-info-val">{{ $tactica->equipo->nombre ?? '—' }}</span>
                                                        </div>
                                                    </div>

                                                    {{-- Alineación --}}
                                                    <div class="modal-info-row">
                                                        <span class="modal-info-lbl">Alineación</span>
                                                        <span class="pill-badge">{{ $tactica->alineacion->nombre ?? '—' }}</span>
                                                    </div>

                                                    {{-- Línea defensiva --}}
                                                    <div class="modal-info-row">
                                                        <span class="modal-info-lbl">Línea defensiva</span>
                                                        <div style="display:flex;align-items:center;gap:6px;">
                                                            <div style="display:flex;gap:3px;">
                                                                @for($i = 1; $i <= 5; $i++)
                                                                    <div style="width:10px;height:10px;border-radius:50%;
                                                                        background:{{ $i <= $nivelLinea ? ($i==5?'#dc2626':($i==4?'#f59e0b':'#1a7a3c')) : 'rgba(255,255,255,0.1)' }};
                                                                        border:1px solid rgba(255,255,255,0.1);"></div>
                                                                @endfor
                                                            </div>
                                                            <span style="font-size:0.72rem;color:#a0a09a;">{{ $lineaTxt }}</span>
                                                        </div>
                                                    </div>

                                                    {{-- Estilos --}}
                                                    <div class="modal-info-row">
                                                        <span class="modal-info-lbl">Est. Ofensivo</span>
                                                        <span class="pill-badge ofensivo">{{ $tactica->estiloOfensivo->nombre ?? '—' }}</span>
                                                    </div>
                                                    <div class="modal-info-row" style="border:none;">
                                                        <span class="modal-info-lbl">Est. Defensivo</span>
                                                        <span class="pill-badge defensivo">{{ $tactica->estiloDefensivo->nombre ?? '—' }}</span>
                                                    </div>

                                                    <hr style="border-color:rgba(255,255,255,0.05);margin:1rem 0;">

                                                    <div style="font-size:0.67rem;font-weight:600;letter-spacing:0.1em;text-transform:uppercase;color:#606060;margin-bottom:0.75rem;">
                                                        Balón parado
                                                    </div>

                                                    @foreach([
                                                        ['bi bi-bullseye','Faltas', $rolFaltas],
                                                        ['bi bi-circle','Penales', $rolPenales],
                                                        ['bi bi-arrow-right-circle','Córner D.', $rolCornerDerecho],
                                                        ['bi bi-arrow-left-circle','Córner I.', $rolCornerIzquierdo],
                                                    ] as [$icon, $lbl, $rol])
                                                    <div style="display:flex;justify-content:space-between;align-items:center;
                                                                padding:0.5rem 0.6rem;border-radius:8px;margin-bottom:4px;
                                                                background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.04);">
                                                        <span style="font-size:0.75rem;color:#606060;">
                                                            <i class="{{ $icon }} me-1"></i>{{ $lbl }}
                                                        </span>
                                                        <span style="font-size:0.78rem;color:{{ $rol?->jugador ? '#f0f0eb' : '#3a3a3a' }};font-weight:500;">
                                                            {{ $rol?->jugador?->nombre ?? '—' }}
                                                        </span>
                                                    </div>
                                                    @endforeach
                                                </div>
                                            </div>

                                            {{-- Columna derecha: cancha --}}
                                            <div class="col-md-8">
                                                <div style="background:#1a1a1a;border:1px solid rgba(255,255,255,0.06);border-radius:12px;padding:1.25rem;height:100%;">
                                                    <div style="font-size:0.67rem;font-weight:600;letter-spacing:0.1em;text-transform:uppercase;color:#606060;margin-bottom:1rem;">
                                                        <i class="bi bi-grid-3x3-gap me-1"></i> Distribución en Cancha
                                                    </div>

                                                    @if(count($posiciones) > 0 && $tactica->equipo)
                                                        <div class="d-flex justify-content-center">
                                                            <div class="cancha-wrapper-sm">
                                                                <div class="cancha-sm">
                                                                    <div class="linea-media"></div>
                                                                    <div class="circulo-central"></div>
                                                                    <div class="area area-superior"></div>
                                                                    <div class="area area-inferior"></div>

                                                                    @foreach($posiciones as $pos)
                                                                        @php
                                                                            $jugador = $jugadoresEquipo->firstWhere('id', $pos['jugador_id'] ?? null);
                                                                            $x = isset($pos['x']) && is_numeric($pos['x']) ? $pos['x'] : 50;
                                                                            $y = isset($pos['y']) && is_numeric($pos['y']) ? $pos['y'] : 50;
                                                                            if ($x > 100) $x = ($x / 560) * 100;
                                                                            if ($y > 100) $y = ($y / 760) * 100;
                                                                            $x = min(max($x, 5), 95);
                                                                            $y = min(max($y, 5), 95);
                                                                        @endphp
                                                                        <div class="player-dot-sm" style="left:{{ $x }}%;top:{{ $y }}%;">
                                                                            <div class="player-avatar-sm {{ !$jugador ? 'empty' : '' }}">
                                                                                @if($jugador?->foto)
                                                                                    <img src="{{ asset('storage/'.$jugador->foto) }}" alt="{{ $jugador->nombre }}">
                                                                                @elseif($jugador)
                                                                                    <span>{{ substr($jugador->nombre, 0, 2) }}</span>
                                                                                @else
                                                                                    <i class="bi bi-person-fill"></i>
                                                                                @endif
                                                                            </div>
                                                                            <div class="player-name-sm">{{ $jugador->nombre ?? '—' }}</div>
                                                                        </div>
                                                                    @endforeach
                                                                </div>
                                                            </div>
                                                        </div>

                                                        {{-- Banca --}}
                                                        @php
                                                            $enCancha  = collect($posiciones)->pluck('jugador_id')->filter()->toArray();
                                                            $suplentes = $jugadoresEquipo->whereNotIn('id', $enCancha);
                                                        @endphp
                                                        @if($suplentes->count())
                                                            <div class="mt-3">
                                                                <div style="font-size:0.67rem;font-weight:600;letter-spacing:0.1em;text-transform:uppercase;color:#606060;margin-bottom:0.5rem;">
                                                                    <i class="bi bi-person-lines-fill me-1"></i> Banca
                                                                </div>
                                                                <div style="display:flex;flex-wrap:wrap;gap:6px;">
                                                                    @foreach($suplentes as $s)
                                                                        <div style="display:flex;align-items:center;gap:6px;background:rgba(255,255,255,0.04);
                                                                                    border:1px solid rgba(255,255,255,0.06);border-radius:8px;padding:4px 10px;">
                                                                            <div style="width:22px;height:22px;border-radius:50%;background:#2e2e2e;
                                                                                        display:flex;align-items:center;justify-content:center;font-size:0.6rem;color:#a0a09a;font-weight:700;">
                                                                                {{ substr($s->nombre, 0, 2) }}
                                                                            </div>
                                                                            <div>
                                                                                <div style="font-size:0.72rem;font-weight:600;color:#f0f0eb;">{{ $s->nombre }}</div>
                                                                                @if($s->tipo)
                                                                                    <div style="font-size:0.62rem;color:#606060;">{{ $s->tipo->nombre }}</div>
                                                                                @endif
                                                                            </div>
                                                                        </div>
                                                                    @endforeach
                                                                </div>
                                                            </div>
                                                        @endif
                                                    @else
                                                        <div style="text-align:center;padding:3rem 0;color:#3a3a3a;">
                                                            <i class="bi bi-diagram-3" style="font-size:2.5rem;display:block;margin-bottom:0.75rem;"></i>
                                                            <div style="font-size:0.875rem;">Sin distribución configurada</div>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Footer --}}
                                    <div class="modal-footer-custom">
                                        <button class="btn-modal-sec" data-bs-dismiss="modal">Cerrar</button>
                                        <a href="{{ route('tacticas-predefinidas.edit', $tactica->id) }}" class="btn-modal-pri">
                                            <i class="bi bi-pencil-square"></i> Editar táctica
                                        </a>
                                    </div>

                                </div>
                            </div>
                        </div>

                    @endforeach
                </tbody>
            </table>
        </div>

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

        .tabla-card{background:#111;border:1px solid rgba(255,255,255,0.06);border-radius:14px;overflow:hidden;}
        .tabla-moderna{width:100%;border-collapse:collapse;}
        .tabla-moderna thead th{background:#0d0d0d;color:#606060;font-size:0.72rem;font-weight:600;
            letter-spacing:0.08em;text-transform:uppercase;padding:0.85rem 1.25rem;
            border-bottom:1px solid rgba(255,255,255,0.05);}
        .tabla-moderna tbody td{padding:0.9rem 1.25rem;border-bottom:1px solid rgba(255,255,255,0.04);
            font-size:0.875rem;color:#a0a09a;vertical-align:middle;}
        .tabla-moderna tbody tr:last-child td{border-bottom:none;}
        .tabla-moderna tbody tr:hover td{background:rgba(255,255,255,0.02);}

        .pill-badge{background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.1);
            color:#a0a09a;font-size:0.72rem;font-weight:500;padding:3px 10px;border-radius:100px;}
        .pill-badge.ofensivo{background:rgba(37,99,235,0.15);border-color:rgba(37,99,235,0.25);color:#60a5fa;}
        .pill-badge.defensivo{background:rgba(22,163,74,0.12);border-color:rgba(22,163,74,0.25);color:#4ade80;}

        .accion-btn{width:32px;height:32px;border-radius:8px;border:1px solid rgba(255,255,255,0.08);
            background:transparent;display:inline-flex;align-items:center;justify-content:center;
            font-size:0.8rem;cursor:pointer;transition:background 0.15s,border-color 0.15s,color 0.15s;
            color:#606060;text-decoration:none;}
        .accion-btn.info:hover   {background:rgba(37,99,235,0.15);border-color:rgba(37,99,235,0.3);color:#60a5fa;}
        .accion-btn.warning:hover{background:rgba(234,179,8,0.15);border-color:rgba(234,179,8,0.3);color:#fde047;}
        .accion-btn.danger:hover {background:rgba(220,38,38,0.15);border-color:rgba(220,38,38,0.3);color:#f87171;}

        .modal-dark{background:#161616!important;border:1px solid rgba(255,255,255,0.08)!important;border-radius:16px!important;color:#f0f0eb!important;}
        .modal-header-custom{display:flex;align-items:center;justify-content:space-between;padding:1.25rem 1.5rem;border-bottom:1px solid rgba(255,255,255,0.06);}
        .modal-footer-custom{padding:1rem 1.5rem;border-top:1px solid rgba(255,255,255,0.06);display:flex;justify-content:flex-end;gap:8px;background:#161616;border-radius:0 0 16px 16px;}
        .modal-close-btn{background:transparent;border:1px solid rgba(255,255,255,0.1);color:#606060;border-radius:8px;
            width:32px;height:32px;display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:0.8rem;transition:color 0.15s,border-color 0.15s;}
        .modal-close-btn:hover{color:#f87171;border-color:rgba(220,38,38,0.3);}
        .modal-info-row{display:flex;justify-content:space-between;align-items:center;padding:0.6rem 0;border-bottom:1px solid rgba(255,255,255,0.04);gap:1rem;}
        .modal-info-lbl{font-size:0.75rem;color:#606060;white-space:nowrap;}
        .modal-info-val{font-size:0.875rem;color:#f0f0eb;text-align:right;}
        .btn-modal-sec{background:transparent;border:1px solid rgba(255,255,255,0.1);color:#a0a09a;border-radius:8px;
            padding:0.5rem 1rem;font-size:0.875rem;font-family:'DM Sans',sans-serif;cursor:pointer;transition:background 0.15s,color 0.15s;}
        .btn-modal-sec:hover{background:rgba(255,255,255,0.06);color:#f0f0eb;}
        .btn-modal-pri{background:#1a7a3c;border:none;color:#fff;border-radius:8px;padding:0.5rem 1.25rem;
            font-size:0.875rem;font-family:'DM Sans',sans-serif;font-weight:500;cursor:pointer;
            display:inline-flex;align-items:center;gap:6px;transition:background 0.15s;text-decoration:none;}
        .btn-modal-pri:hover{background:#23a352;color:#fff;}

        /* Cancha modal */
        .cancha-wrapper-sm{padding:8px;border-radius:12px;background:linear-gradient(135deg,#14532d,#166534);box-shadow:0 8px 20px rgba(0,0,0,.4);display:inline-block;}
        .cancha-sm{position:relative;width:400px;height:300px;
            background:linear-gradient(90deg,transparent 49.9%,#fff 50%,#fff 50.1%,transparent 50.1%),
                       repeating-linear-gradient(to bottom,#3f9c48 0px,#3f9c48 20px,#34853d 20px,#34853d 40px);
            border:3px solid #fff;border-radius:15px;overflow:hidden;margin:0 auto;}
        .cancha-sm .linea-media{position:absolute;top:50%;left:0;width:100%;height:2px;background:#fff;transform:translateY(-50%);}
        .cancha-sm .circulo-central{position:absolute;top:50%;left:50%;width:50px;height:50px;border:2px solid #fff;border-radius:50%;transform:translate(-50%,-50%);background:transparent;}
        .cancha-sm .area{position:absolute;left:50%;width:80px;height:50px;border:2px solid #fff;border-radius:10px;transform:translateX(-50%);background:transparent;}
        .cancha-sm .area-superior{top:0;border-bottom:none;}
        .cancha-sm .area-inferior{bottom:0;border-top:none;}
        .player-dot-sm{position:absolute;width:50px;transform:translate(-50%,-50%);display:flex;flex-direction:column;align-items:center;gap:2px;z-index:10;}
        .player-avatar-sm{width:30px;height:30px;border-radius:50%;border:2px solid #fff;
            background:radial-gradient(circle at 30% 30%,#38bdf8,#1d4ed8);display:flex;align-items:center;
            justify-content:center;overflow:hidden;box-shadow:0 2px 6px rgba(0,0,0,.35);font-size:0.6rem;font-weight:700;color:#f9fafb;}
        .player-avatar-sm.empty{background:radial-gradient(circle at 30% 30%,#6b7280,#374151);}
        .player-avatar-sm img{width:100%;height:100%;object-fit:cover;}
        .player-name-sm{font-size:0.5rem;font-weight:600;color:#f9fafb;text-align:center;text-shadow:0 1px 2px rgba(0,0,0,.7);
            white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:50px;
            background:rgba(0,0,0,0.5);padding:1px 3px;border-radius:3px;}

        /* SweetAlert */
        .swal2-popup{background:#161616!important;color:#f0f0eb!important;border:1px solid rgba(255,255,255,0.08)!important;border-radius:16px!important;}
        .swal2-title{color:#f0f0eb!important;}
        .swal2-html-container{color:#a0a09a!important;}
        .swal2-confirm{background:#dc2626!important;border-radius:8px!important;}
        .swal2-cancel{background:#2e2e2e!important;border-radius:8px!important;color:#a0a09a!important;}
    </style>
    @endpush

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.querySelectorAll('.delete-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const form = this.closest('form');
                Swal.fire({
                    title: '¿Eliminar táctica?',
                    text: 'Esta acción no se puede deshacer.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar',
                    background: '#161616', color: '#f0f0eb',
                    confirmButtonColor: '#dc2626', cancelButtonColor: '#2e2e2e',
                }).then(r => { if (r.isConfirmed) form.submit(); });
            });
        });
    </script>
    @endpush

</x-app-layout>