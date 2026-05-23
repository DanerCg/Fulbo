<!-- DataTables CSS/JS (necesarios) -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

<x-app-layout>
    <x-slot name="header">
        <h2 class="fw-bold text-white">
            <i class="bi bi-people-fill me-2"></i> Jugadores
        </h2>
    </x-slot>

    <div class="container-fluid">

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

        {{-- HEADER DE TABLA (estilo igual a usuarios) --}}
        <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
            <div>
                <div style="font-size:0.72rem;font-weight:600;letter-spacing:0.1em;text-transform:uppercase;color:#606060;">
                    Sistema
                </div>
                <div style="font-size:1.05rem;font-weight:600;color:#f0f0eb;">
                    Gestión de Jugadores
                    <span style="background:rgba(255,255,255,0.07);border:1px solid rgba(255,255,255,0.1);
                                 color:#a0a09a;font-size:0.75rem;font-weight:400;
                                 padding:2px 10px;border-radius:100px;margin-left:8px;">
                        {{ $jugadores->count() }} registros
                    </span>
                </div>
            </div>
            <button type="button" class="btn-nuevo" data-bs-toggle="modal" data-bs-target="#modalCreateJugador">
                <i class="bi bi-plus-lg"></i> Nuevo Jugador
            </button>
        </div>

        {{-- TABLA (con la misma clase tabla-moderna) --}}
        <div class="tabla-card">
            <table id="tablaJugadores" class="tabla-moderna">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Foto</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Tipo</th>
                        <th>Equipo</th>
                        <th>Nacionalidad</th>
                        <th>Selección</th>
                        <th style="text-align:center;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($jugadores as $jugador)
                        <tr>
                            <td style="color:#606060;font-size:0.8rem;">{{ $jugador->id }}</td>
                            <td>
                                <div class="avatar-jugador">
                                    @if($jugador->foto)
                                        <img src="{{ asset('storage/' . $jugador->foto) }}" alt="Foto">
                                    @else
                                        <i class="bi bi-person-circle"></i>
                                    @endif
                                </div>
                            </td>
                            <td><span style="font-weight:500;color:#f0f0eb;">{{ $jugador->nombre }}</span></td>
                            <td style="color:#a0a09a;">{{ $jugador->apellido }}</td>
                            <td style="color:#a0a09a;">{{ $jugador->tipo->nombre ?? '-' }}</td>
                            <td style="color:#a0a09a;">{{ $jugador->equipo->nombre ?? '—' }}</td>
                            <td style="color:#a0a09a;">{{ $jugador->nacionalidad ?? '—' }}</td>
                            <td style="color:#a0a09a;">{{ $jugador->seleccion->nombre ?? $jugador->seleccion->pais ?? '—' }}</td>
                            <td style="text-align:center;">
                                <div style="display:flex;align-items:center;justify-content:center;gap:6px;">
                                    <button class="accion-btn info" title="Ver detalles"
                                            data-bs-toggle="modal" data-bs-target="#modalShow{{ $jugador->id }}">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <button class="accion-btn warning" title="Editar"
                                            data-bs-toggle="modal" data-bs-target="#modalEdit{{ $jugador->id }}">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="{{ route('jugadores.destroy', $jugador->id) }}" method="POST" class="d-inline delete-form">
                                        @csrf @method('DELETE')
                                        <button type="button" class="accion-btn danger delete-btn" title="Eliminar">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        {{-- MODAL SHOW (estilo oscuro) --}}
                        <div class="modal fade" id="modalShow{{ $jugador->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content modal-dark">
                                    <div class="modal-header-custom">
                                        <div style="display:flex;align-items:center;gap:12px;">
                                            <div class="avatar-jugador lg">
                                                @if($jugador->foto)
                                                    <img src="{{ asset('storage/' . $jugador->foto) }}" alt="Foto">
                                                @else
                                                    <i class="bi bi-person-circle"></i>
                                                @endif
                                            </div>
                                            <div>
                                                <div style="font-weight:600;font-size:1rem;color:#f0f0eb;">{{ $jugador->nombre }} {{ $jugador->apellido }}</div>
                                                <div style="font-size:0.78rem;color:#606060;">
                                                    {{ $jugador->tipo->nombre ?? 'Sin tipo' }}
                                                </div>
                                            </div>
                                        </div>
                                        <button type="button" class="modal-close-btn" data-bs-dismiss="modal">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </div>
                                    <div class="modal-body-custom">
                                        <div class="info-row">
                                            <span class="info-lbl"><i class="bi bi-tag"></i> Nombre completo</span>
                                            <span class="info-val">{{ $jugador->nombre }} {{ $jugador->apellido }}</span>
                                        </div>
                                        <div class="info-row">
                                            <span class="info-lbl"><i class="bi bi-building"></i> Equipo</span>
                                            <span class="info-val">{{ $jugador->equipo->nombre ?? 'Sin equipo' }}</span>
                                        </div>
                                        <div class="info-row">
                                            <span class="info-lbl"><i class="bi bi-flag"></i> Nacionalidad</span>
                                            <span class="info-val">{{ $jugador->nacionalidad ?? '—' }}</span>
                                        </div>
                                        <div class="info-row">
                                            <span class="info-lbl"><i class="bi bi-globe2"></i> Selección</span>
                                            <span class="info-val">{{ $jugador->seleccion->nombre ?? $jugador->seleccion->pais ?? 'Sin selección' }}</span>
                                        </div>
                                        <div class="info-row">
                                            <span class="info-lbl"><i class="bi bi-calendar"></i> Registrado</span>
                                            <span class="info-val">{{ $jugador->created_at->format('d/m/Y H:i') }}</span>
                                        </div>
                                        @if($jugador->updated_at)
                                        <div class="info-row" style="border:none;">
                                            <span class="info-lbl"><i class="bi bi-clock-history"></i> Actualizado</span>
                                            <span class="info-val">{{ $jugador->updated_at->format('d/m/Y H:i') }}</span>
                                        </div>
                                        @endif
                                    </div>
                                    <div class="modal-footer-custom">
                                        <button class="btn-modal-sec" data-bs-dismiss="modal">Cerrar</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- MODAL EDIT (estilo oscuro) --}}
                        <div class="modal fade" id="modalEdit{{ $jugador->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                <div class="modal-content modal-dark">
                                    <div class="modal-header-custom" style="background:rgba(234,179,8,0.08);border-bottom-color:rgba(234,179,8,0.15);">
                                        <div style="display:flex;align-items:center;gap:10px;">
                                            <i class="bi bi-pencil-square" style="color:#fde047;"></i>
                                            <span style="font-weight:600;color:#f0f0eb;">Editar Jugador — {{ $jugador->nombre }}</span>
                                        </div>
                                        <button type="button" class="modal-close-btn" data-bs-dismiss="modal">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </div>
                                    <form action="{{ route('jugadores.update', $jugador->id) }}" method="POST" enctype="multipart/form-data">
                                        @csrf @method('PUT')
                                        <div class="modal-body-custom">
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label class="form-label-custom">Nombre</label>
                                                    <input type="text" name="nombre" class="form-input-custom" value="{{ $jugador->nombre }}" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label-custom">Apellido</label>
                                                    <input type="text" name="apellido" class="form-input-custom" value="{{ $jugador->apellido }}" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label-custom">Tipo de Jugador</label>
                                                    <select name="tipo_jugador_id" class="form-input-custom" required>
                                                        @foreach($tipos as $tipo)
                                                            <option value="{{ $tipo->id }}" {{ $jugador->tipo_jugador_id == $tipo->id ? 'selected' : '' }}>{{ $tipo->nombre }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label-custom">Equipo</label>
                                                    <select name="equipo_id" class="form-input-custom">
                                                        <option value="">-- Sin equipo --</option>
                                                        @foreach($equipos as $equipo)
                                                            <option value="{{ $equipo->id }}" {{ $jugador->equipo_id == $equipo->id ? 'selected' : '' }}>{{ $equipo->nombre }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label-custom">Nacionalidad</label>
                                                    <input type="text" name="nacionalidad" class="form-input-custom" value="{{ $jugador->nacionalidad }}" placeholder="Ej: España, Brasil">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label-custom">Selección nacional</label>
                                                    <select name="seleccion_id" class="form-input-custom">
                                                        <option value="">— Sin selección —</option>
                                                        @foreach($selecciones as $sel)
                                                            <option value="{{ $sel->id }}" {{ $jugador->seleccion_id == $sel->id ? 'selected' : '' }}>{{ $sel->nombre ?? $sel->pais }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label-custom">Foto actual</label>
                                                    @if($jugador->foto)
                                                        <div class="avatar-jugador" style="width:60px;height:60px;">
                                                            <img src="{{ asset('storage/' . $jugador->foto) }}" alt="Foto">
                                                        </div>
                                                    @else
                                                        <span class="text-muted">Sin foto</span>
                                                    @endif
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label-custom">Actualizar foto</label>
                                                    <input type="file" name="foto" class="form-input-custom" accept="image/*">
                                                    <div class="small text-muted mt-1">Máx. 2MB. Deja vacío para mantener.</div>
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

    </div>

    {{-- MODAL CREATE (estilo oscuro) --}}
    <div class="modal fade" id="modalCreateJugador" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content modal-dark">
                <div class="modal-header-custom" style="background:rgba(26,122,60,0.08);border-bottom-color:rgba(26,122,60,0.2);">
                    <div style="display:flex;align-items:center;gap:10px;">
                        <i class="bi bi-person-plus-fill" style="color:#23a352;"></i>
                        <span style="font-weight:600;color:#f0f0eb;">Registrar Nuevo Jugador</span>
                    </div>
                    <button type="button" class="modal-close-btn" data-bs-dismiss="modal">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
                <form action="{{ route('jugadores.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body-custom">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label-custom">Nombre</label>
                                <input type="text" name="nombre" class="form-input-custom" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Apellido</label>
                                <input type="text" name="apellido" class="form-input-custom" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Tipo de Jugador</label>
                                <select name="tipo_jugador_id" class="form-input-custom" required>
                                    <option value="">-- Selecciona un tipo --</option>
                                    @foreach($tipos as $tipo)
                                        <option value="{{ $tipo->id }}">{{ $tipo->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Equipo</label>
                                <select name="equipo_id" class="form-input-custom">
                                    <option value="">-- Sin equipo --</option>
                                    @foreach($equipos as $equipo)
                                        <option value="{{ $equipo->id }}">{{ $equipo->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Nacionalidad</label>
                                <input type="text" name="nacionalidad" class="form-input-custom" placeholder="Ej: España, Bolivia">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Selección nacional</label>
                                <select name="seleccion_id" class="form-input-custom">
                                    <option value="">— Sin selección —</option>
                                    @foreach($selecciones as $sel)
                                        <option value="{{ $sel->id }}">{{ $sel->nombre ?? $sel->pais }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Foto del jugador</label>
                                <input type="file" name="foto" class="form-input-custom" accept="image/*">
                                <div class="small text-muted mt-1">Máx. 2MB. Formatos: JPG, PNG.</div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer-custom">
                        <button type="button" class="btn-modal-sec" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn-modal-pri">Guardar Jugador</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('styles')
    <style>
        /* ── Botón nuevo (idéntico a usuarios) ─────────────────── */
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

        /* ── Tabla (mismo estilo que usuarios) ──────────────────── */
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

        /* ── Avatar para foto (circular, similar a avatar-user) ─── */
        .avatar-jugador {
            width: 40px; height: 40px;
            border-radius: 50%;
            background: #1e1e1e;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: #a0a09a;
            border: 1px solid rgba(255,255,255,0.1);
            overflow: hidden;
            margin: 0 auto;
        }
        .avatar-jugador.lg {
            width: 50px; height: 50px;
            font-size: 1.8rem;
        }
        .avatar-jugador img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* ── Botones de acción (mismos que usuarios) ────────────── */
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

        /* ── Modales oscuros (idénticos) ───────────────────────── */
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
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            font-size: 0.8rem;
            transition: color 0.15s, border-color 0.15s;
        }
        .modal-close-btn:hover { color: #f87171; border-color: rgba(220,38,38,0.3); }

        /* Info rows en modal show */
        .info-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.75rem 0;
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

        /* Formularios en modales */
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
        .form-input-custom::placeholder { color: #3a3a3a; }
        .form-input-custom[type="file"] {
            padding: 0.4rem 0.85rem;
        }
        .form-input-custom[type="file"]::file-selector-button {
            background: #2e2e2e;
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 6px;
            color: #f0f0eb;
            padding: 0.3rem 0.8rem;
            margin-right: 0.8rem;
            cursor: pointer;
        }

        /* Botones modales */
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

        /* Personalización de DataTables para que combine con el modo oscuro */
        .dataTables_wrapper .dataTables_filter input,
        .dataTables_wrapper .dataTables_length select {
            background: #1e1e1e;
            border: 1px solid rgba(255,255,255,0.1);
            color: #f0f0eb;
            border-radius: 8px;
            padding: 0.3rem 0.75rem;
        }
        .dataTables_wrapper .dataTables_filter input:focus,
        .dataTables_wrapper .dataTables_length select:focus {
            border-color: #1a7a3c;
            outline: none;
            box-shadow: 0 0 0 2px rgba(26,122,60,0.2);
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            background: #1e1e1e;
            border: 1px solid rgba(255,255,255,0.1);
            color: #a0a09a !important;
            border-radius: 6px;
            margin: 0 2px;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: #1a7a3c;
            border-color: #1a7a3c;
            color: #fff !important;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: #2e2e2e;
            border-color: rgba(255,255,255,0.2);
            color: #f0f0eb !important;
        }
        .dataTables_wrapper .dataTables_info {
            color: #a0a09a;
        }
        .dt-buttons .btn {
            background: #2e2e2e;
            border: 1px solid rgba(255,255,255,0.1);
            color: #f0f0eb;
            border-radius: 8px;
            margin-right: 5px;
        }
        .dt-buttons .btn-success {
            background: #1a7a3c;
            border-color: #1a7a3c;
        }
        .dt-buttons .btn-danger {
            background: #dc2626;
            border-color: #dc2626;
        }
        .dt-buttons .btn-dark {
            background: #2e2e2e;
            border-color: rgba(255,255,255,0.1);
        }

        /* SweetAlert oscuro */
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
        $(document).ready(function () {
            $('#tablaJugadores').DataTable({
                dom: 'Bfrtip',
                buttons: [
                    {
                        extend: 'excelHtml5',
                        text: '<i class="bi bi-file-excel me-1"></i> Exportar Excel',
                        className: 'btn btn-success btn-sm'
                    },
                    {
                        extend: 'pdfHtml5',
                        text: '<i class="bi bi-file-pdf me-1"></i> Exportar PDF',
                        className: 'btn btn-danger btn-sm',
                        orientation: 'landscape',
                        pageSize: 'A4'
                    },
                    {
                        extend: 'print',
                        text: '<i class="bi bi-printer me-1"></i> Imprimir',
                        className: 'btn btn-dark btn-sm'
                    }
                ],
                language: {
                    url: "https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json"
                },
                pageLength: 15,
                ordering: true,
                responsive: true
            });
        });

        // Confirmación de eliminación (SweetAlert oscuro, igual que en usuarios)
        document.querySelectorAll('.delete-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const form = this.closest('form');
                const row = this.closest('tr');
                const nombre = row.querySelector('td:nth-child(3) span')?.innerText || 'este jugador';
                Swal.fire({
                    title: '¿Eliminar jugador?',
                    html: `Estás a punto de eliminar a <strong>${nombre}</strong><br><span style="color:#f87171;">Esta acción no se puede deshacer.</span>`,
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
                        Swal.fire({
                            title: 'Procesando...',
                            text: 'Eliminando jugador',
                            allowOutsideClick: false,
                            background: '#161616',
                            didOpen: () => Swal.showLoading()
                        });
                        form.submit();
                    }
                });
            });
        });
    </script>
    @endpush
</x-app-layout>