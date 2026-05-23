<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="d-flex align-items-center gap-3">
                <!-- Botón Volver -->
                <a href="{{ route('partidos.fases', $competicion) }}" class="btn-back">
                    <i class="bi bi-arrow-left"></i>
                </a>

                <!-- Logo de la competición -->
                <div class="avatar-logo" style="width: 40px; height: 40px; border-radius: 10px;">
                    @if($competicion->imagen || $competicion->logo)
                        <img src="{{ asset('storage/' . ($competicion->imagen ?? $competicion->logo)) }}" alt="{{ $competicion->nombre }}">
                    @else
                        <i class="bi bi-trophy-fill"></i>
                    @endif
                </div>

                <div>
                    <h2 class="fw-bold text-white mb-0">
                        {{ $competicion->nombre }} - {{ $fase }}
                    </h2>
                    <p class="text-muted mb-0 small">
                        <i class="bi bi-info-circle me-1"></i>
                        Mostrando {{ $partidos->count() }} partidos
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

        @if($partidos->isEmpty())
            <div class="text-center py-5">
                <i class="bi bi-calendar-x fs-1 text-muted"></i>
                <h4 class="mt-3 text-white">No hay partidos en esta fase</h4>
                <p class="text-muted">No se han registrado partidos para {{ $fase }} de {{ $competicion->nombre }}</p>
                <button type="button" class="btn-nuevo mt-3" data-bs-toggle="modal" data-bs-target="#modalCreatePartido">
                    <i class="bi bi-plus-lg me-1"></i> Crear Primer Partido
                </button>
            </div>
        @else
            <div class="tabla-card">
                <table class="tabla-moderna">
                    <thead>
                        <tr>
                            <th>Local</th>
                            <th>Marcador</th>
                            <th>Visitante</th>
                            <th>Fecha</th>
                            <th>Estado</th>
                            <th style="text-align:center;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($partidos as $p)
                            <tr>
                                <!-- Local -->
                                <td>
                                    <div class="team-badge">
                                        <div class="avatar-logo" style="width: 56px; height: 56px; border-radius: 10px; margin: 0 auto;">
                                            @if($p->equipoLocal && $p->equipoLocal->logo)
                                                <img src="{{ asset('storage/' . $p->equipoLocal->logo) }}" alt="Logo">
                                            @else
                                                <i class="bi bi-people"></i>
                                            @endif
                                        </div>
                                        <div class="team-name">{{ $p->equipoLocal->nombre }}</div>
                                    </div>
                                </td>

                                <!-- Marcador -->
                                <td class="score">
                                    {{ $p->marcador_local }} - {{ $p->marcador_visitante }}
                                </td>

                                <!-- Visitante -->
                                <td>
                                    <div class="team-badge">
                                        <div class="avatar-logo" style="width: 56px; height: 56px; border-radius: 10px; margin: 0 auto;">
                                            @if($p->equipoVisitante && $p->equipoVisitante->logo)
                                                <img src="{{ asset('storage/' . $p->equipoVisitante->logo) }}" alt="Logo">
                                            @else
                                                <i class="bi bi-people"></i>
                                            @endif
                                        </div>
                                        <div class="team-name">{{ $p->equipoVisitante->nombre }}</div>
                                    </div>
                                </td>

                                <!-- Fecha -->
                                <td>{{ \Carbon\Carbon::parse($p->fecha)->format('d/m/Y') }}</td>

                                <td>
                                    @if($p->estado_partido === 'programado')
                                        <span class="badge estado-programado">Programado</span>
                                    @elseif($p->estado_partido === 'en_juego')
                                        <span class="badge estado-enjuego">En juego</span>
                                    @else
                                        <span class="badge estado-finalizado">Finalizado</span>
                                    @endif
                                </td>

                                <td style="text-align:center;">
                                    <div class="d-flex justify-content-center gap-2">
                                        <button class="accion-btn info" title="Ver detalles"
                                                data-bs-toggle="modal" data-bs-target="#modalShow{{ $p->id }}">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="accion-btn warning" title="Editar"
                                                data-bs-toggle="modal" data-bs-target="#modalEdit{{ $p->id }}">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <form action="{{ route('partidos.destroy', $p->id) }}" method="POST" class="d-inline delete-form">
                                            @csrf @method('DELETE')
                                            <button type="button" class="accion-btn danger delete-btn" title="Eliminar">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                            {{-- MODAL SHOW --}}
                            <div class="modal fade" id="modalShow{{ $p->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                    <div class="modal-content modal-dark">
                                        <div class="modal-header-custom">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="avatar-logo" style="width: 48px; height: 48px;">
                                                    @if($competicion->imagen ?? $competicion->logo)
                                                        <img src="{{ asset('storage/' . ($competicion->imagen ?? $competicion->logo)) }}" alt="Logo">
                                                    @else
                                                        <i class="bi bi-trophy-fill"></i>
                                                    @endif
                                                </div>
                                                <div>
                                                    <div class="fw-bold text-white">{{ $competicion->nombre }}</div>
                                                    <div class="small text-muted">{{ $p->fase }}</div>
                                                </div>
                                            </div>
                                            <button type="button" class="modal-close-btn" data-bs-dismiss="modal">
                                                <i class="bi bi-x-lg"></i>
                                            </button>
                                        </div>
                                        <div class="modal-body-custom">
                                            <div class="text-center mb-4">
                                                <div class="d-flex justify-content-center align-items-center gap-4 flex-wrap">
                                                    <!-- Local -->
                                                    <div class="text-center">
                                                        <div class="avatar-logo" style="width: 80px; height: 80px; border-radius: 16px; margin: 0 auto;">
                                                            @if($p->equipoLocal && $p->equipoLocal->logo)
                                                                <img src="{{ asset('storage/' . $p->equipoLocal->logo) }}" alt="Logo">
                                                            @else
                                                                <i class="bi bi-people fs-1"></i>
                                                            @endif
                                                        </div>
                                                        <div class="fw-bold mt-2 text-white">{{ $p->equipoLocal->nombre }}</div>
                                                    </div>
                                                    <div class="fs-2 fw-bold text-warning">
                                                        {{ $p->marcador_local }} <span class="text-muted">-</span> {{ $p->marcador_visitante }}
                                                    </div>
                                                    <div class="text-center">
                                                        <div class="avatar-logo" style="width: 80px; height: 80px; border-radius: 16px; margin: 0 auto;">
                                                            @if($p->equipoVisitante && $p->equipoVisitante->logo)
                                                                <img src="{{ asset('storage/' . $p->equipoVisitante->logo) }}" alt="Logo">
                                                            @else
                                                                <i class="bi bi-people fs-1"></i>
                                                            @endif
                                                        </div>
                                                        <div class="fw-bold mt-2 text-white">{{ $p->equipoVisitante->nombre }}</div>
                                                    </div>
                                                </div>
                                            </div>

                                            <hr class="my-3" style="border-color:rgba(255,255,255,0.06);">

                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="info-row">
                                                        <span class="info-lbl">Competición</span>
                                                        <span class="info-val">{{ $p->competicion->nombre }}</span>
                                                    </div>
                                                    <div class="info-row">
                                                        <span class="info-lbl">Fase</span>
                                                        <span class="info-val">{{ $p->fase }}</span>
                                                    </div>
                                                    <div class="info-row">
                                                        <span class="info-lbl">Fecha</span>
                                                        <span class="info-val">{{ \Carbon\Carbon::parse($p->fecha)->format('d/m/Y') }}</span>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="info-row">
                                                        <span class="info-lbl">Estadio</span>
                                                        <span class="info-val">{{ $p->estadio ?: 'No especificado' }}</span>
                                                    </div>
                                                    <div class="info-row">
                                                        <span class="info-lbl">Estado</span>
                                                        <span class="info-val">{{ ucfirst($p->estado_partido) }}</span>
                                                    </div>
                                                    <div class="info-row" style="border-bottom:none;">
                                                        <span class="info-lbl">Notas</span>
                                                        <span class="info-val">{{ $p->notas ?: '—' }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer-custom">
                                            <button class="btn-modal-sec" data-bs-dismiss="modal">Cerrar</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- MODAL EDIT --}}
                            <div class="modal fade" id="modalEdit{{ $p->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                    <div class="modal-content modal-dark">
                                        <div class="modal-header-custom" style="background:rgba(234,179,8,0.08);border-bottom-color:rgba(234,179,8,0.15);">
                                            <div class="d-flex align-items-center gap-2">
                                                <i class="bi bi-pencil-square" style="color:#fde047;"></i>
                                                <span class="fw-semibold text-white">Editar Partido</span>
                                            </div>
                                            <button type="button" class="modal-close-btn" data-bs-dismiss="modal">
                                                <i class="bi bi-x-lg"></i>
                                            </button>
                                        </div>
                                        <form action="{{ route('partidos.update', $p->id) }}" method="POST">
                                            @csrf @method('PUT')
                                            <div class="modal-body-custom">
                                                <div class="row g-3">
                                                    <div class="col-md-6">
                                                        <label class="form-label-custom">Competición</label>
                                                        <select name="competicion_id" class="form-input-custom" required>
                                                            <option value="{{ $competicion->id }}" selected>{{ $competicion->nombre }}</option>
                                                            @foreach($competiciones as $co)
                                                                @if($co->id != $competicion->id)
                                                                    <option value="{{ $co->id }}" data-formato="{{ $co->formato }}" @selected($co->id == $p->competicion_id)>
                                                                        {{ $co->nombre }}
                                                                    </option>
                                                                @endif
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label-custom">Fase</label>
                                                        <select name="fase" class="form-input-custom" data-current="{{ $p->fase }}" required>
                                                            <option value="{{ $fase }}" selected>{{ $fase }}</option>
                                                            @foreach(['Jornada 1','Jornada 2','Jornada 3','Grupo A','Grupo B','Octavos','Cuartos','Semifinal','Final'] as $faseOpt)
                                                                @if($faseOpt != $fase)
                                                                    <option value="{{ $faseOpt }}" @selected($faseOpt == $p->fase)>{{ $faseOpt }}</option>
                                                                @endif
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label-custom">Fecha</label>
                                                        <input type="date" name="fecha" class="form-input-custom" value="{{ \Carbon\Carbon::parse($p->fecha)->format('Y-m-d') }}" required>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label-custom">Equipo Local</label>
                                                        <select name="equipo_local_id" class="form-input-custom" required>
                                                            @foreach($equipos as $e)
                                                                <option value="{{ $e->id }}" @selected($e->id == $p->equipo_local_id)>{{ $e->nombre }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label-custom">Equipo Visitante</label>
                                                        <select name="equipo_visitante_id" class="form-input-custom" required>
                                                            @foreach($equipos as $e)
                                                                <option value="{{ $e->id }}" @selected($e->id == $p->equipo_visitante_id)>{{ $e->nombre }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label-custom">Marcador Local</label>
                                                        <input type="number" name="marcador_local" class="form-input-custom" value="{{ $p->marcador_local }}">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label-custom">Marcador Visitante</label>
                                                        <input type="number" name="marcador_visitante" class="form-input-custom" value="{{ $p->marcador_visitante }}">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label-custom">Estado</label>
                                                        <select name="estado_partido" class="form-input-custom" required>
                                                            <option value="programado" @selected($p->estado_partido == 'programado')>Programado</option>
                                                            <option value="en_juego" @selected($p->estado_partido == 'en_juego')>En juego</option>
                                                            <option value="finalizado" @selected($p->estado_partido == 'finalizado')>Finalizado</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-12">
                                                        <label class="form-label-custom">Estadio</label>
                                                        <div class="d-flex gap-2">
                                                            <select name="estadio_select" class="form-input-custom estadio-select">
                                                                <option value="">— Seleccionar estadio —</option>
                                                                @foreach($estadios as $s)
                                                                    <option value="{{ $s->nombre }}" data-id="{{ $s->id }}" @selected($s->nombre == $p->estadio)>
                                                                        {{ $s->nombre }} ({{ $s->ubicacion }})
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                            <input type="text" class="form-input-custom estadio-search" list="stadios-list" placeholder="Buscar estadio..." value="{{ $p->estadio }}">
                                                        </div>
                                                        <input type="hidden" name="estadio" class="estadio-hidden" value="{{ $p->estadio }}">
                                                    </div>
                                                    <div class="col-12">
                                                        <label class="form-label-custom">Notas</label>
                                                        <textarea name="notas" class="form-input-custom" rows="3">{{ $p->notas }}</textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer-custom">
                                                <button type="button" class="btn-modal-sec" data-bs-dismiss="modal">Cancelar</button>
                                                <button type="submit" class="btn-modal-pri">Guardar cambios</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

    </div>

    {{-- MODAL CREATE --}}
    <div class="modal fade" id="modalCreatePartido" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content modal-dark">
                <div class="modal-header-custom" style="background:rgba(26,122,60,0.08);border-bottom-color:rgba(26,122,60,0.2);">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-plus-circle" style="color:#23a352;"></i>
                        <span class="fw-semibold text-white">Nuevo Partido en {{ $fase }}</span>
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
                            <div class="col-md-6">
                                <label class="form-label-custom">Estado del Partido</label>
                                <select name="estado_partido" class="form-input-custom" required>
                                    <option value="programado">Programado</option>
                                    <option value="en_juego">En juego</option>
                                    <option value="finalizado">Finalizado</option>
                                </select>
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
        /* ========== ESTILOS UNIFICADOS OSCUROS ========== */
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
            font-size: 1.6rem;
            color: #a0a09a;
        }
        .avatar-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .tabla-card {
            background: #111;
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 14px;
            overflow: hidden;
        }
        .tabla-moderna {
            width: 100%;
            border-collapse: collapse;
        }
        .tabla-moderna thead th {
            background: #0d0d0d;
            color: #606060;
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 0.85rem 1.25rem;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }
        .tabla-moderna tbody td {
            padding: 0.9rem 1.25rem;
            border-bottom: 1px solid rgba(255,255,255,0.04);
            font-size: 0.875rem;
            color: #a0a09a;
            vertical-align: middle;
        }
        .tabla-moderna tbody tr:last-child td { border-bottom: none; }
        .tabla-moderna tbody tr:hover td { background: rgba(255,255,255,0.02); }

        .team-badge { text-align: center; }
        .team-name { font-weight: 500; color: #f0f0eb; margin-top: 6px; font-size: 0.8rem; }
        .score { font-weight: 700; font-size: 1.1rem; color: #fde047; }

        .badge {
            padding: 0.3rem 0.6rem;
            border-radius: 30px;
            font-size: 0.7rem;
            font-weight: 500;
        }
        .estado-programado { background: #d97706; color: #fff; }
        .estado-enjuego { background: #2563eb; color: #fff; }
        .estado-finalizado { background: #16a34a; color: #fff; }

        .accion-btn {
            width: 32px; height: 32px;
            border-radius: 8px;
            border: 1px solid rgba(255,255,255,0.08);
            background: transparent;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 0.8rem;
            cursor: pointer;
            transition: background 0.15s, border-color 0.15s, color 0.15s;
            color: #606060;
        }
        .accion-btn.info:hover    { background: rgba(37,99,235,0.15); border-color: rgba(37,99,235,0.3); color: #60a5fa; }
        .accion-btn.warning:hover { background: rgba(234,179,8,0.15); border-color: rgba(234,179,8,0.3); color: #fde047; }
        .accion-btn.danger:hover  { background: rgba(220,38,38,0.15); border-color: rgba(220,38,38,0.3); color: #f87171; }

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

        .info-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.6rem 0;
            border-bottom: 1px solid rgba(255,255,255,0.04);
            gap: 1rem;
        }
        .info-lbl {
            font-size: 0.78rem;
            color: #606060;
            display: flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }
        .info-val {
            font-size: 0.875rem;
            color: #f0f0eb;
            text-align: right;
        }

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
        .form-input-custom[type="file"] { padding: 0.4rem 0.85rem; }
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
            font-family: 'DM Sans', sans-serif;
            cursor: pointer;
            transition: background 0.15s, color 0.15s;
        }
        .btn-modal-sec:hover { background: rgba(255,255,255,0.06); color: #f0f0eb; }
        .btn-modal-pri {
            background: #1a7a3c;
            border: none;
            color: #fff;
            border-radius: 8px;
            padding: 0.5rem 1.25rem;
            font-size: 0.875rem;
            font-family: 'DM Sans', sans-serif;
            font-weight: 500;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: background 0.15s;
        }
        .btn-modal-pri:hover { background: #23a352; }

        .swal2-popup {
            background: #161616 !important;
            color: #f0f0eb !important;
            border: 1px solid rgba(255,255,255,0.08) !important;
            border-radius: 16px !important;
        }
        .swal2-title { color: #f0f0eb !important; }
        .swal2-html-container { color: #a0a09a !important; }
        .swal2-confirm { background: #dc2626 !important; border-radius: 8px !important; }
        .swal2-cancel  { background: #2e2e2e !important; border-radius: 8px !important; color: #a0a09a !important; }
    </style>
    @endpush

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.querySelectorAll('.delete-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const form = this.closest('form');
                const row = this.closest('tr');
                const local = row.querySelector('.team-name')?.innerText || 'este partido';
                Swal.fire({
                    title: '¿Eliminar partido?',
                    html: `Estás a punto de eliminar el partido <strong>${local}</strong><br><span style="color:#f87171;">Esta acción no se puede deshacer.</span>`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar',
                    background: '#161616',
                    color: '#f0f0eb',
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#2e2e2e',
                }).then(result => {
                    if (result.isConfirmed) {
                        Swal.fire({ title: 'Procesando...', text: 'Eliminando partido', allowOutsideClick: false, background: '#161616', didOpen: () => Swal.showLoading() });
                        form.submit();
                    }
                });
            });
        });

        // Estadios: sincronización entre select, input y hidden
        const listaEstadios = @json($estadios->pluck('nombre') ?? []);
        if (!document.getElementById('stadios-list')) {
            const datalist = document.createElement('datalist');
            datalist.id = 'stadios-list';
            document.body.appendChild(datalist);
        }
        const datalistEl = document.getElementById('stadios-list');
        datalistEl.innerHTML = '';
        listaEstadios.forEach(s => {
            const opt = document.createElement('option');
            opt.value = s;
            datalistEl.appendChild(opt);
        });

        function initEstadioSincronizacion(container) {
            const select = container.querySelector('.estadio-select');
            const search = container.querySelector('.estadio-search');
            const hidden = container.querySelector('.estadio-hidden');
            if (!select || !search || !hidden) return;
            select.addEventListener('change', () => {
                const val = select.value || '';
                search.value = val;
                hidden.value = val;
            });
            search.addEventListener('input', () => {
                const val = search.value || '';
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
        }

        document.querySelectorAll('.modal-content').forEach(modal => initEstadioSincronizacion(modal));
        // Para modales que se añaden dinámicamente, se ejecuta al abrir
        document.addEventListener('show.bs.modal', function(e) {
            initEstadioSincronizacion(e.target);
        });

        // Generación de fases según formato (liga -> jornadas)
        function generarFases(container, formato) {
            const faseSelect = container.querySelector('select[name="fase"]');
            if (!faseSelect) return;
            const currentVal = faseSelect.value;
            if (formato === 'liga') {
                let options = '<option value="">Seleccione fase...</option>';
                for (let i = 1; i <= 38; i++) options += `<option value="Jornada ${i}">Jornada ${i}</option>`;
                faseSelect.innerHTML = options;
            } else if (formato === 'copa' || formato === 'champions' || formato === 'eliminacion') {
                let options = '<option value="">Seleccione fase...</option>';
                const fases = ['Octavos', 'Cuartos', 'Semifinal', 'Final'];
                fases.forEach(f => options += `<option value="${f}">${f}</option>`);
                faseSelect.innerHTML = options;
            } else if (formato === 'grupos') {
                let options = '<option value="">Seleccione fase...</option>';
                for (let i = 65; i <= 72; i++) options += `<option value="Grupo ${String.fromCharCode(i)}">Grupo ${String.fromCharCode(i)}</option>`;
                options += '<option value="Octavos">Octavos</option><option value="Cuartos">Cuartos</option><option value="Semifinal">Semifinal</option><option value="Final">Final</option>';
                faseSelect.innerHTML = options;
            }
            if (currentVal && faseSelect.querySelector(`option[value="${currentVal}"]`)) faseSelect.value = currentVal;
        }

        document.querySelectorAll('select[name="competicion_id"]').forEach(sel => {
            const container = sel.closest('.modal-content') || sel.closest('form');
            const formato = sel.selectedOptions[0]?.dataset.formato;
            if (formato) generarFases(container, formato);
            sel.addEventListener('change', function() {
                const newFormato = this.selectedOptions[0]?.dataset.formato;
                generarFases(this.closest('.modal-content') || this.closest('form'), newFormato);
            });
        });

        // Sincronizar estadio por defecto según equipo local
        const estadioPorEquipo = @json($estadioPorEquipo ?? []);
        document.querySelectorAll('select[name="equipo_local_id"]').forEach(sel => {
            const aplicar = () => {
                const equipoId = sel.value;
                const container = sel.closest('.modal-content') || sel.closest('form');
                const selectEstadio = container.querySelector('.estadio-select');
                const searchEstadio = container.querySelector('.estadio-search');
                const hiddenEstadio = container.querySelector('.estadio-hidden');
                if (!selectEstadio) return;
                const defaultName = estadioPorEquipo[equipoId] || '';
                let matched = false;
                Array.from(selectEstadio.options).forEach(opt => {
                    if (opt.value === defaultName) { opt.selected = true; matched = true; }
                });
                if (matched) {
                    if (searchEstadio) searchEstadio.value = defaultName;
                    if (hiddenEstadio) hiddenEstadio.value = defaultName;
                } else {
                    if (searchEstadio) searchEstadio.value = defaultName;
                    if (hiddenEstadio) hiddenEstadio.value = defaultName;
                    selectEstadio.value = '';
                }
            };
            aplicar();
            sel.addEventListener('change', aplicar);
        });
    </script>
    @endpush
</x-app-layout>