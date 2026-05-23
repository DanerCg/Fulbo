<x-entrenador-layout>
    <x-slot name="header">
        <h2 class="fw-bold text-white">
            <i class="bi bi-people-fill me-2"></i> Mi Plantilla — {{ $equipo->nombre }}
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
                    Plantilla de jugadores
                    <span style="background:rgba(255,255,255,0.07);border:1px solid rgba(255,255,255,0.1);
                                 color:#a0a09a;font-size:0.75rem;font-weight:400;
                                 padding:2px 10px;border-radius:100px;margin-left:8px;">
                        {{ $jugadores->count() }} jugadores
                    </span>
                </div>
            </div>

            {{-- Filtros por tipo --}}
            <div style="display:flex;gap:6px;flex-wrap:wrap;">
                <button onclick="filtrar('')" class="filtro-btn active" id="btn-todos">
                    Todos
                </button>
                @foreach($jugadores->pluck('tipoJugador.nombre')->unique()->filter() as $tipo)
                <button onclick="filtrar('{{ $tipo }}')" class="filtro-btn" id="btn-{{ Str::slug($tipo) }}">
                    {{ $tipo }}
                </button>
                @endforeach
            </div>
        </div>

        @if($jugadores->isEmpty())
            <div style="background:#111;border:1px solid rgba(255,255,255,0.06);border-radius:14px;
                        padding:3rem;text-align:center;">
                <i class="bi bi-people" style="font-size:2.5rem;color:#3a3a3a;display:block;margin-bottom:1rem;"></i>
                <div style="font-size:1rem;font-weight:600;color:#f0f0eb;margin-bottom:0.5rem;">Sin jugadores</div>
                <div style="font-size:0.85rem;color:#606060;">Tu plantilla aún no tiene jugadores registrados.</div>
            </div>
        @else
            {{-- GRID DE JUGADORES --}}
            <div class="jugadores-grid" id="jugadoresGrid">
                @foreach($jugadores as $jugador)
                <div class="jugador-card" data-tipo="{{ $jugador->tipoJugador->nombre ?? '' }}">

                    {{-- Foto --}}
                    <div class="jugador-foto-wrap">
                        @if($jugador->foto)
                            <img src="{{ asset('storage/'.$jugador->foto) }}"
                                 alt="{{ $jugador->nombre }}"
                                 class="jugador-foto">
                        @else
                            <div class="jugador-foto-placeholder">
                                {{ substr($jugador->nombre, 0, 1) }}{{ substr($jugador->apellido ?? '', 0, 1) }}
                            </div>
                        @endif
                        {{-- Tipo badge --}}
                        <div class="jugador-tipo-badge">
                            {{ $jugador->tipoJugador->nombre ?? '—' }}
                        </div>
                    </div>

                    {{-- Info --}}
                    <div class="jugador-info">
                        <div class="jugador-nombre">
                            {{ $jugador->nombre }} {{ $jugador->apellido }}
                        </div>
                        @if($jugador->nacionalidad)
                        <div class="jugador-detalle">
                            <i class="bi bi-globe"></i> {{ $jugador->nacionalidad }}
                        </div>
                        @endif
                        @if($jugador->seleccion)
                        <div class="jugador-detalle">
                            <i class="bi bi-flag"></i> {{ $jugador->seleccion->nombre }}
                        </div>
                        @endif
                    </div>

                    {{-- Acción --}}
                    <button class="jugador-btn-ver"
                            data-bs-toggle="modal"
                            data-bs-target="#modalJugador{{ $jugador->id }}">
                        <i class="bi bi-eye"></i> Ver detalles
                    </button>
                </div>

                {{-- MODAL --}}
                <div class="modal fade" id="modalJugador{{ $jugador->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content modal-dark">

                            <div class="modal-header-custom"
                                 style="background:rgba(30,64,175,0.1);border-bottom-color:rgba(30,64,175,0.2);">
                                <div style="display:flex;align-items:center;gap:12px;">
                                    @if($jugador->foto)
                                        <img src="{{ asset('storage/'.$jugador->foto) }}"
                                             style="width:44px;height:44px;border-radius:50%;object-fit:cover;border:2px solid rgba(96,165,250,0.3);">
                                    @else
                                        <div style="width:44px;height:44px;border-radius:50%;background:rgba(30,64,175,0.3);
                                                    display:flex;align-items:center;justify-content:center;
                                                    font-size:0.85rem;font-weight:700;color:#60a5fa;">
                                            {{ substr($jugador->nombre, 0, 1) }}{{ substr($jugador->apellido ?? '', 0, 1) }}
                                        </div>
                                    @endif
                                    <div>
                                        <div style="font-weight:700;font-size:1rem;color:#f0f0eb;">
                                            {{ $jugador->nombre }} {{ $jugador->apellido }}
                                        </div>
                                        <div style="font-size:0.75rem;">
                                            <span style="background:rgba(96,165,250,0.12);border:1px solid rgba(96,165,250,0.2);
                                                         color:#60a5fa;padding:2px 8px;border-radius:100px;font-size:0.65rem;font-weight:600;">
                                                {{ $jugador->tipoJugador->nombre ?? '—' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <button type="button" class="modal-close-btn" data-bs-dismiss="modal">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </div>

                            <div class="modal-body" style="background:#161616;padding:1.5rem;">
                                <div class="row g-4">
                                    {{-- Foto grande --}}
                                    <div class="col-md-4 text-center">
                                        @if($jugador->foto)
                                            <img src="{{ asset('storage/'.$jugador->foto) }}"
                                                 style="width:160px;height:160px;border-radius:50%;object-fit:cover;
                                                        border:3px solid rgba(96,165,250,0.3);box-shadow:0 8px 24px rgba(0,0,0,0.4);">
                                        @else
                                            <div style="width:160px;height:160px;border-radius:50%;background:rgba(30,64,175,0.2);
                                                        border:3px solid rgba(96,165,250,0.2);display:flex;align-items:center;
                                                        justify-content:center;font-size:2.5rem;font-weight:700;color:#60a5fa;margin:0 auto;">
                                                {{ substr($jugador->nombre, 0, 1) }}{{ substr($jugador->apellido ?? '', 0, 1) }}
                                            </div>
                                        @endif
                                        <div style="margin-top:1rem;font-size:1rem;font-weight:600;color:#f0f0eb;">
                                            {{ $jugador->nombre }} {{ $jugador->apellido }}
                                        </div>
                                        <div style="font-size:0.8rem;color:#606060;">{{ $equipo->nombre }}</div>
                                    </div>

                                    {{-- Info --}}
                                    <div class="col-md-8">
                                        <div style="font-size:0.67rem;font-weight:600;letter-spacing:0.1em;text-transform:uppercase;color:#606060;margin-bottom:0.75rem;">
                                            Información del jugador
                                        </div>
                                        @foreach([
                                            ['bi-person-badge', 'Tipo', $jugador->tipoJugador?->nombre ?? '—'],
                                            ['bi-globe', 'Nacionalidad', $jugador->nacionalidad ?? '—'],
                                            ['bi-flag', 'Selección', $jugador->seleccion?->nombre ?? '—'],
                                        ] as [$icon, $lbl, $val])
                                        <div style="display:flex;justify-content:space-between;align-items:center;
                                                    padding:0.7rem 0;border-bottom:1px solid rgba(255,255,255,0.04);">
                                            <span style="font-size:0.78rem;color:#606060;display:flex;align-items:center;gap:7px;">
                                                <i class="bi {{ $icon }}"></i>{{ $lbl }}
                                            </span>
                                            <span style="font-size:0.875rem;color:#f0f0eb;font-weight:500;">{{ $val }}</span>
                                        </div>
                                        @endforeach

                                        {{-- Estadísticas si existen --}}
                                        @if($jugador->estadisticas && $jugador->estadisticas->count() > 0)
                                        <div style="margin-top:1rem;">
                                            <div style="font-size:0.67rem;font-weight:600;letter-spacing:0.1em;text-transform:uppercase;color:#606060;margin-bottom:0.75rem;">
                                                Estadísticas
                                            </div>
                                            <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:8px;">
                                                @foreach($jugador->estadisticas->take(6) as $stat)
                                                <div style="background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.06);
                                                            border-radius:8px;padding:0.6rem;text-align:center;">
                                                    <div style="font-family:'Bebas Neue',sans-serif;font-size:1.3rem;color:#60a5fa;">
                                                        {{ $stat->valor ?? '—' }}
                                                    </div>
                                                    <div style="font-size:0.65rem;color:#606060;">{{ $stat->tipoEstadistica?->nombre ?? '—' }}</div>
                                                </div>
                                                @endforeach
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="modal-footer-custom">
                                <button class="btn-modal-sec" data-bs-dismiss="modal">Cerrar</button>
                            </div>

                        </div>
                    </div>
                </div>

                @endforeach
            </div>
        @endif

    </div>

    @push('styles')
    <style>
        .jugadores-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 14px;
        }
        .jugador-card {
            background: #111;
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 14px;
            padding: 1.25rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            transition: border-color 0.15s, transform 0.1s;
        }
        .jugador-card:hover {
            border-color: rgba(96,165,250,0.2);
            transform: translateY(-3px);
        }
        .jugador-foto-wrap {
            position: relative;
            margin-bottom: 0.85rem;
        }
        .jugador-foto {
            width: 80px; height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 2.5px solid rgba(96,165,250,0.25);
            box-shadow: 0 4px 14px rgba(0,0,0,0.4);
        }
        .jugador-foto-placeholder {
            width: 80px; height: 80px;
            border-radius: 50%;
            background: rgba(30,64,175,0.2);
            border: 2.5px solid rgba(96,165,250,0.2);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem; font-weight: 700; color: #60a5fa;
        }
        .jugador-tipo-badge {
            position: absolute;
            bottom: -6px; left: 50%;
            transform: translateX(-50%);
            background: rgba(30,64,175,0.9);
            border: 1px solid rgba(96,165,250,0.3);
            color: #60a5fa;
            font-size: 0.6rem;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 100px;
            white-space: nowrap;
        }
        .jugador-nombre {
            font-size: 0.9rem;
            font-weight: 600;
            color: #f0f0eb;
            margin-top: 0.5rem;
            margin-bottom: 0.35rem;
        }
        .jugador-info { width: 100%; }
        .jugador-detalle {
            font-size: 0.75rem;
            color: #606060;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            margin-bottom: 3px;
        }
        .jugador-btn-ver {
            margin-top: 1rem;
            width: 100%;
            background: rgba(30,64,175,0.15);
            border: 1px solid rgba(30,64,175,0.3);
            color: #60a5fa;
            border-radius: 8px;
            padding: 0.45rem 0.85rem;
            font-size: 0.8rem;
            font-weight: 500;
            font-family: 'DM Sans', sans-serif;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: background 0.15s;
        }
        .jugador-btn-ver:hover { background: rgba(30,64,175,0.3); }

        /* Filtros */
        .filtro-btn {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.08);
            color: #a0a09a;
            border-radius: 8px;
            padding: 0.35rem 0.85rem;
            font-size: 0.78rem;
            font-family: 'DM Sans', sans-serif;
            cursor: pointer;
            transition: background 0.15s, border-color 0.15s, color 0.15s;
        }
        .filtro-btn:hover, .filtro-btn.active {
            background: rgba(30,64,175,0.2);
            border-color: rgba(96,165,250,0.3);
            color: #60a5fa;
        }

        /* Modal */
        .modal-dark { background:#161616!important;border:1px solid rgba(255,255,255,0.08)!important;border-radius:16px!important; }
        .modal-header-custom { display:flex;align-items:center;justify-content:space-between;padding:1.25rem 1.5rem;border-bottom:1px solid rgba(255,255,255,0.06); }
        .modal-footer-custom { padding:1rem 1.5rem;border-top:1px solid rgba(255,255,255,0.06);display:flex;justify-content:flex-end;gap:8px;background:#161616;border-radius:0 0 16px 16px; }
        .modal-close-btn { background:transparent;border:1px solid rgba(255,255,255,0.1);color:#606060;border-radius:8px;width:32px;height:32px;display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:0.8rem; }
        .modal-close-btn:hover { color:#f87171;border-color:rgba(220,38,38,0.3); }
        .btn-modal-sec { background:transparent;border:1px solid rgba(255,255,255,0.1);color:#a0a09a;border-radius:8px;padding:0.5rem 1rem;font-size:0.875rem;font-family:'DM Sans',sans-serif;cursor:pointer; }
        .btn-modal-sec:hover { background:rgba(255,255,255,0.06);color:#f0f0eb; }
    </style>
    @endpush

    @push('scripts')
    <script>
        function filtrar(tipo) {
            // Actualizar botones activos
            document.querySelectorAll('.filtro-btn').forEach(b => b.classList.remove('active'));
            const btnId = tipo === '' ? 'btn-todos' : 'btn-' + tipo.toLowerCase().replace(/\s+/g, '-');
            const btn = document.getElementById(btnId);
            if (btn) btn.classList.add('active');

            // Filtrar cards
            document.querySelectorAll('.jugador-card').forEach(card => {
                const cardTipo = card.getAttribute('data-tipo');
                card.style.display = (tipo === '' || cardTipo === tipo) ? 'flex' : 'none';
            });
        }
    </script>
    @endpush

</x-entrenador-layout>