<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="d-flex align-items-center gap-3">
                <!-- Botón Volver -->
                <a href="{{ route('partidos.competiciones') }}" class="btn-back">
                    <i class="bi bi-arrow-left"></i>
                </a>

                <!-- Logo de la competición -->
                <div class="avatar-logo" style="width: 48px; height: 48px; border-radius: 12px;">
                    @if($competicion->imagen || $competicion->logo)
                        <img src="{{ asset('storage/' . ($competicion->imagen ?? $competicion->logo)) }}" alt="{{ $competicion->nombre }}">
                    @else
                        <i class="bi bi-trophy-fill"></i>
                    @endif
                </div>

                <div>
                    <h2 class="fw-bold text-white mb-0">
                        {{ $competicion->nombre }}
                    </h2>
                    <p class="text-muted mb-0 small">
                        <i class="bi bi-list-ol me-1"></i> Selecciona una fase para ver sus partidos
                    </p>
                </div>
            </div>

            <button type="button" class="btn-nuevo" data-bs-toggle="modal" data-bs-target="#modalCreatePartido">
                <i class="bi bi-plus-lg me-1"></i> Nuevo Partido
            </button>
        </div>
    </x-slot>

    <div class="container-fluid py-4">

        {{-- ALERTAS --}}
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 mb-4" role="alert"
                 style="background:rgba(220,38,38,0.1);border-left:3px solid #dc2626 !important;color:#fca5a5;">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" style="filter:invert(1);opacity:0.5;"></button>
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 mb-4" role="alert"
                 style="background:rgba(22,163,74,0.1);border-left:3px solid #16a34a !important;color:#86efac;">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" style="filter:invert(1);opacity:0.5;"></button>
            </div>
        @endif

        <!-- Tarjeta de información de la competición (oscura) -->
        <div class="info-card mb-4">
            <div class="info-card-header">
                <i class="bi bi-info-circle-fill me-1"></i> Información de la competición
            </div>
            <div class="info-card-body">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="d-flex flex-wrap gap-3">
                            @if($competicion->formato)
                                <span class="badge-competicion">
                                    <i class="bi bi-diagram-3 me-1"></i>{{ ucfirst($competicion->formato) }}
                                </span>
                            @endif
                            @if($competicion->pais)
                                <span class="badge-competicion">
                                    <i class="bi bi-geo-alt me-1"></i>{{ $competicion->pais }}
                                </span>
                            @endif
                            <span class="badge-competicion">
                                <i class="bi bi-calendar-week me-1"></i>{{ $fases->count() }} fases
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4 text-md-end mt-3 mt-md-0">
                        <div class="stats-pill">
                            <div class="stats-pill-label">Total de partidos</div>
                            <div class="stats-pill-value">{{ $fases->sum('partidos_count') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if($fases->isEmpty())
            <div class="text-center py-5">
                <i class="bi bi-calendar-x fs-1 text-muted"></i>
                <h4 class="mt-3 text-white">No hay fases creadas</h4>
                <p class="text-muted mb-4">Esta competición aún no tiene partidos registrados.</p>
                <div class="d-flex gap-3 justify-content-center">
                    <a href="{{ route('partidos.competiciones') }}" class="btn-cancelar">
                        <i class="bi bi-arrow-left me-2"></i> Volver
                    </a>
                    <button type="button" class="btn-nuevo" data-bs-toggle="modal" data-bs-target="#modalCreatePartido">
                        <i class="bi bi-plus-lg me-1"></i> Crear Primer Partido
                    </button>
                </div>
            </div>
        @else
            <div class="row g-4">
                @foreach($fases as $faseItem)
                    <div class="col-md-6 col-lg-4">
                        <div class="card-fase">
                            <div class="card-fase-body">
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <div class="fase-icon">
                                        @if(str_contains($faseItem->fase, 'Jornada'))
                                            <i class="bi bi-calendar-week"></i>
                                        @elseif(str_contains($faseItem->fase, 'Grupo'))
                                            <i class="bi bi-grid-3x3"></i>
                                        @elseif(in_array($faseItem->fase, ['Octavos', 'Cuartos', 'Semifinal', 'Final']))
                                            <i class="bi bi-trophy"></i>
                                        @else
                                            <i class="bi bi-calendar-event"></i>
                                        @endif
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5 class="card-fase-title mb-0">{{ $faseItem->fase }}</h5>
                                        <small class="text-muted">{{ $competicion->nombre }}</small>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top" style="border-top-color:rgba(255,255,255,0.06);">
                                    <span class="badge-fase">
                                        <i class="bi bi-flag me-1"></i>
                                        {{ $faseItem->partidos_count }} partidos
                                    </span>

                                    @php
                                        $partidosFase = \App\Models\Partido::where('competicion_id', $competicion->id)
                                            ->where('fase', $faseItem->fase)
                                            ->get();
                                        $finalizados = $partidosFase->where('estado_partido', 'finalizado')->count();
                                    @endphp

                                    @if($finalizados > 0)
                                        <span class="badge-fase success">
                                            <i class="bi bi-check-circle me-1"></i>
                                            {{ $finalizados }} finalizados
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="card-fase-footer">
                                <a href="{{ route('partidos.index', ['competicion' => $competicion, 'fase' => $faseItem->fase]) }}" class="btn-card-fase">
                                    <i class="bi bi-eye me-2"></i> Ver Partidos
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Estadísticas resumen -->
            <div class="resumen-section mt-5">
                <h5 class="resumen-title">
                    <i class="bi bi-bar-chart me-2"></i> Resumen por fase
                </h5>
                <div class="row g-3">
                    <div class="col-md-3">
                        <div class="resumen-card">
                            <div class="resumen-label">Total de fases</div>
                            <div class="resumen-value">{{ $fases->count() }}</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="resumen-card">
                            <div class="resumen-label">Total partidos</div>
                            <div class="resumen-value">{{ $fases->sum('partidos_count') }}</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="resumen-card">
                            <div class="resumen-label">Jornadas</div>
                            <div class="resumen-value">{{ $fases->filter(fn($f) => str_contains($f->fase, 'Jornada'))->count() }}</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="resumen-card">
                            <div class="resumen-label">Fases eliminatorias</div>
                            <div class="resumen-value">{{ $fases->filter(fn($f) => in_array($f->fase, ['Octavos', 'Cuartos', 'Semifinal', 'Final']))->count() }}</div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

    </div>

    {{-- MODAL CREATE PARTIDO (oscuro, con estadios) --}}
    <div class="modal fade" id="modalCreatePartido" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content modal-dark">
                <div class="modal-header-custom" style="background:rgba(26,122,60,0.08);border-bottom-color:rgba(26,122,60,0.2);">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-plus-circle" style="color:#23a352;"></i>
                        <span class="fw-semibold text-white">Nuevo Partido - {{ $competicion->nombre }}</span>
                    </div>
                    <button type="button" class="modal-close-btn" data-bs-dismiss="modal">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
                <form action="{{ route('partidos.store') }}" method="POST">
                    @csrf
                    <div class="modal-body-custom">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label-custom">Competición</label>
                                <select name="competicion_id" class="form-input-custom" required>
                                    <option value="{{ $competicion->id }}" selected>{{ $competicion->nombre }}</option>
                                    @foreach($competiciones as $co)
                                        @if($co->id != $competicion->id)
                                            <option value="{{ $co->id }}" data-formato="{{ $co->formato }}">{{ $co->nombre }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Fase</label>
                                <select name="fase" class="form-input-custom" required>
                                    <option value="">Seleccione fase...</option>
                                    @foreach(['Jornada 1','Jornada 2','Jornada 3','Jornada 4','Jornada 5','Jornada 6','Jornada 7','Jornada 8','Jornada 9','Jornada 10','Jornada 11','Jornada 12','Jornada 13','Jornada 14','Jornada 15','Jornada 16','Jornada 17','Jornada 18','Jornada 19','Jornada 20','Jornada 21','Jornada 22','Jornada 23','Jornada 24','Jornada 25','Jornada 26','Jornada 27','Jornada 28','Jornada 29','Jornada 30','Jornada 31','Jornada 32','Jornada 33','Jornada 34','Jornada 35','Jornada 36','Jornada 37','Jornada 38','Grupo A','Grupo B','Grupo C','Grupo D','Grupo E','Grupo F','Grupo G','Grupo H','Octavos','Cuartos','Semifinal','Final'] as $faseOpt)
                                        <option value="{{ $faseOpt }}">{{ $faseOpt }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Fecha</label>
                                <input type="date" name="fecha" class="form-input-custom" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Equipo Local</label>
                                <select name="equipo_local_id" class="form-input-custom" required>
                                    <option value="">Seleccione...</option>
                                    @foreach($equipos as $e)
                                        <option value="{{ $e->id }}">{{ $e->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Equipo Visitante</label>
                                <select name="equipo_visitante_id" class="form-input-custom" required>
                                    <option value="">Seleccione...</option>
                                    @foreach($equipos as $e)
                                        <option value="{{ $e->id }}">{{ $e->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Estado del Partido</label>
                                <select name="estado_partido" class="form-input-custom" required>
                                    <option value="programado">Programado</option>
                                    <option value="en_juego">En juego</option>
                                    <option value="finalizado">Finalizado</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label-custom">Estadio</label>
                                <div class="d-flex gap-2">
                                    <select name="estadio_select" class="form-input-custom estadio-select">
                                        <option value="">— Seleccionar estadio —</option>
                                        @foreach($estadios as $s)
                                            <option value="{{ $s->nombre }}" data-id="{{ $s->id }}">{{ $s->nombre }} ({{ $s->ubicacion }})</option>
                                        @endforeach
                                    </select>
                                    <input type="text" class="form-input-custom estadio-search" list="stadios-list" placeholder="Buscar estadio...">
                                </div>
                                <input type="hidden" name="estadio" class="estadio-hidden">
                            </div>
                            <div class="col-12">
                                <label class="form-label-custom">Notas</label>
                                <textarea name="notas" class="form-input-custom" rows="2"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer-custom">
                        <button type="button" class="btn-modal-sec" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn-modal-pri">Guardar partido</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('styles')
    <style>
        /* ========== ESTILOS UNIFICADOS (oscuro) ========== */
        .btn-back {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 10px;
            width: 40px;
            height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #a0a09a;
            font-size: 1.2rem;
            transition: all 0.2s;
            text-decoration: none;
        }
        .btn-back:hover {
            background: rgba(255,255,255,0.1);
            color: #f0f0eb;
            border-color: rgba(255,255,255,0.2);
        }

        .btn-nuevo {
            background: #1a7a3c;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 0.5rem 1.1rem;
            font-size: 0.875rem;
            font-weight: 500;
            font-family: 'DM Sans', sans-serif;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            transition: background 0.15s, transform 0.1s;
        }
        .btn-nuevo:hover { background: #23a352; transform: translateY(-1px); }

        .avatar-logo {
            background: #1e1e1e;
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            font-size: 1.8rem;
            color: #a0a09a;
        }
        .avatar-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        /* Tarjeta de información */
        .info-card {
            background: #111;
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 14px;
            overflow: hidden;
        }
        .info-card-header {
            padding: 0.85rem 1.25rem;
            background: rgba(0,0,0,0.2);
            border-bottom: 1px solid rgba(255,255,255,0.06);
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #606060;
        }
        .info-card-body {
            padding: 1.25rem;
        }
        .badge-competicion {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            color: #a0a09a;
            padding: 0.4rem 0.8rem;
            border-radius: 30px;
            font-size: 0.75rem;
            font-weight: 500;
        }
        .stats-pill {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 12px;
            padding: 0.5rem 1rem;
            display: inline-block;
            text-align: center;
        }
        .stats-pill-label {
            font-size: 0.65rem;
            text-transform: uppercase;
            color: #606060;
            letter-spacing: 0.05em;
        }
        .stats-pill-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: #f0f0eb;
            line-height: 1.2;
        }

        /* Tarjetas de fase */
        .card-fase {
            background: #1e1e1e;
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 16px;
            overflow: hidden;
            transition: border-color 0.2s, transform 0.1s;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .card-fase:hover {
            border-color: rgba(255,255,255,0.15);
            transform: translateY(-2px);
        }
        .card-fase-body {
            padding: 1.25rem;
            flex: 1;
        }
        .card-fase-footer {
            background: rgba(0,0,0,0.2);
            border-top: 1px solid rgba(255,255,255,0.06);
            padding: 0.9rem 1.25rem;
        }
        .fase-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: rgba(255,255,255,0.05);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: #a0a09a;
        }
        .card-fase-title {
            font-weight: 600;
            font-size: 1rem;
            color: #f0f0eb;
        }
        .badge-fase {
            background: rgba(255,255,255,0.05);
            color: #a0a09a;
            padding: 0.3rem 0.8rem;
            border-radius: 30px;
            font-size: 0.7rem;
            font-weight: 500;
        }
        .badge-fase.success {
            background: rgba(22,163,74,0.15);
            color: #86efac;
        }
        .btn-card-fase {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            background: #2e2e2e;
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 10px;
            padding: 0.55rem;
            color: #f0f0eb;
            font-size: 0.85rem;
            font-weight: 500;
            text-decoration: none;
            transition: background 0.15s;
        }
        .btn-card-fase:hover {
            background: #3a3a3a;
            color: #fff;
        }

        /* Resumen */
        .resumen-section {
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(255,255,255,0.06);
        }
        .resumen-title {
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #a0a09a;
            margin-bottom: 1rem;
        }
        .resumen-card {
            background: #111;
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 12px;
            padding: 1rem;
            text-align: center;
        }
        .resumen-label {
            font-size: 0.7rem;
            text-transform: uppercase;
            color: #606060;
            letter-spacing: 0.05em;
            margin-bottom: 0.25rem;
        }
        .resumen-value {
            font-size: 1.3rem;
            font-weight: 700;
            color: #f0f0eb;
        }

        /* Botón cancelar (volver) */
        .btn-cancelar {
            background: rgba(220,38,38,0.1);
            border: 1px solid rgba(220,38,38,0.25);
            color: #f87171;
            border-radius: 8px;
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: background 0.15s;
        }
        .btn-cancelar:hover {
            background: rgba(220,38,38,0.2);
            color: #f87171;
        }

        /* Modales oscuros */
        .modal-dark {
            background: #161616 !important;
            border: 1px solid rgba(255,255,255,0.08) !important;
            border-radius: 16px !important;
            color: #f0f0eb !important;
        }
        .modal-header-custom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,0.06);
        }
        .modal-body-custom {
            padding: 1.5rem;
        }
        .modal-footer-custom {
            padding: 1rem 1.5rem;
            border-top: 1px solid rgba(255,255,255,0.06);
            display: flex;
            justify-content: flex-end;
            gap: 8px;
        }
        .modal-close-btn {
            background: transparent;
            border: 1px solid rgba(255,255,255,0.1);
            color: #606060;
            border-radius: 8px;
            width: 32px; height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 0.8rem;
            transition: color 0.15s, border-color 0.15s;
        }
        .modal-close-btn:hover { color: #f87171; border-color: rgba(220,38,38,0.3); }

        /* Formularios */
        .form-label-custom {
            display: block;
            font-size: 0.78rem;
            font-weight: 500;
            color: #a0a09a;
            margin-bottom: 6px;
            letter-spacing: 0.02em;
        }
        .form-input-custom {
            width: 100%;
            background: #1e1e1e;
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 8px;
            color: #f0f0eb;
            font-size: 0.875rem;
            font-family: 'DM Sans', sans-serif;
            padding: 0.5rem 0.85rem;
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        .form-input-custom:focus {
            outline: none;
            border-color: #1a7a3c;
            box-shadow: 0 0 0 3px rgba(26,122,60,0.2);
        }
        select.form-input-custom {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%23606060' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.75rem center;
            background-size: 14px;
        }
        .btn-modal-sec {
            background: transparent;
            border: 1px solid rgba(255,255,255,0.1);
            color: #a0a09a;
            border-radius: 8px;
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
            cursor: pointer;
            transition: background 0.15s;
        }
        .btn-modal-sec:hover { background: rgba(255,255,255,0.06); color: #f0f0eb; }
        .btn-modal-pri {
            background: #1a7a3c;
            border: none;
            color: #fff;
            border-radius: 8px;
            padding: 0.5rem 1.25rem;
            font-size: 0.875rem;
            font-weight: 500;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: background 0.15s;
        }
        .btn-modal-pri:hover { background: #23a352; }
    </style>
    @endpush

    @push('scripts')
    <script>
        // Mapa equipo_id -> estadio por defecto y lógica de sincronización
        const estadioPorEquipo = @json($estadioPorEquipo ?? []);
        const estadioPorEquipoId = @json($estadioPorEquipoId ?? []);
        const listaEstadios = @json($estadios->pluck('nombre') ?? []);

        document.addEventListener('DOMContentLoaded', function () {
            // Crear datalist para búsqueda de estadios
            let datalist = document.getElementById('stadios-list');
            if (!datalist) {
                datalist = document.createElement('datalist');
                datalist.id = 'stadios-list';
                document.body.appendChild(datalist);
            }
            datalist.innerHTML = '';
            listaEstadios.forEach(s => {
                const opt = document.createElement('option');
                opt.value = s;
                datalist.appendChild(opt);
            });

            // Sincronización de estadio según equipo local
            document.querySelectorAll('select[name="equipo_local_id"]').forEach(sel => {
                const aplicar = () => {
                    const equipoId = sel.value;
                    const container = sel.closest('.modal-content') || sel.closest('form') || document;
                    const estadioSelect = container.querySelector('.estadio-select');
                    const estadioSearch = container.querySelector('.estadio-search');
                    const estadioHidden = container.querySelector('.estadio-hidden');
                    if (!estadioSelect || !estadioHidden) return;
                    const defaultEstadioName = estadioPorEquipo[equipoId] ?? '';
                    let matched = false;
                    Array.from(estadioSelect.options).forEach(opt => {
                        if (opt.value === defaultEstadioName || opt.getAttribute('data-id') == estadioPorEquipoId[equipoId]) {
                            opt.selected = true;
                            matched = true;
                        }
                    });
                    if (matched) {
                        if (estadioSearch) estadioSearch.value = defaultEstadioName;
                        estadioHidden.value = defaultEstadioName;
                    } else {
                        if (estadioSearch) estadioSearch.value = defaultEstadioName;
                        estadioHidden.value = defaultEstadioName;
                        estadioSelect.value = '';
                    }
                };
                aplicar();
                sel.addEventListener('change', aplicar);
            });

            // Sincronización entre select, input y hidden
            document.querySelectorAll('.estadio-select').forEach(sel => {
                sel.addEventListener('change', function () {
                    const container = this.closest('.modal-content') || this.closest('form') || document;
                    const search = container.querySelector('.estadio-search');
                    const hidden = container.querySelector('.estadio-hidden');
                    const val = this.value || '';
                    if (search) search.value = val;
                    if (hidden) hidden.value = val;
                });
            });

            document.querySelectorAll('.estadio-search').forEach(input => {
                input.addEventListener('input', function () {
                    const container = this.closest('.modal-content') || this.closest('form') || document;
                    const select = container.querySelector('.estadio-select');
                    const hidden = container.querySelector('.estadio-hidden');
                    if (!select || !hidden) return;
                    const val = this.value || '';
                    let matched = false;
                    Array.from(select.options).forEach(opt => {
                        if (opt.value === val) {
                            opt.selected = true;
                            matched = true;
                        }
                    });
                    if (!matched) select.value = '';
                    hidden.value = val;
                });
            });
        });
    </script>
    @endpush
</x-app-layout>