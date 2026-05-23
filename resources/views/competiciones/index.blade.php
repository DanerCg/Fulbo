<x-app-layout>
    <x-slot name="header">
        <h2 class="fw-bold text-white">
            <i class="bi bi-trophy-fill me-2"></i> Competiciones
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

        {{-- HEADER DE TABLA --}}
        <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
            <div>
                <div style="font-size:0.72rem;font-weight:600;letter-spacing:0.1em;text-transform:uppercase;color:#606060;">
                    Sistema
                </div>
                <div style="font-size:1.05rem;font-weight:600;color:#f0f0eb;">
                    Gestión de Competiciones
                    <span style="background:rgba(255,255,255,0.07);border:1px solid rgba(255,255,255,0.1);
                                 color:#a0a09a;font-size:0.75rem;font-weight:400;
                                 padding:2px 10px;border-radius:100px;margin-left:8px;">
                        {{ $competiciones->count() }} registros
                    </span>
                </div>
            </div>
            <button type="button" class="btn-nuevo" data-bs-toggle="modal" data-bs-target="#modalCreateCompeticion">
                <i class="bi bi-plus-lg"></i> Nueva Competición
            </button>
        </div>

        {{-- TABLA --}}
        <div class="tabla-card">
            <table class="tabla-moderna">
                <thead>
                    <tr>
                        <th>Logo</th>
                        <th>Nombre</th>
                        <th>Temporada</th>
                        <th>Formato</th>
                        <th>Ámbito</th>
                        <th>Federación</th>
                        <th>División</th>
                        <th>Confederación</th>
                        <th style="text-align:center;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($competiciones as $c)
                        <tr>
                            {{-- LOGO --}}
                            <td style="text-align:center;">
                                <div class="avatar-logo">
                                    @if($c->imagen)
                                        <img src="{{ asset('storage/' . $c->imagen) }}" alt="Logo">
                                    @else
                                        <i class="bi bi-trophy-fill"></i>
                                    @endif
                                </div>
                            </td>
                            <td><span style="font-weight:500;color:#f0f0eb;">{{ $c->nombre }}</span></td>
                            <td style="color:#a0a09a;">{{ $c->temporada ?? '—' }}</td>
                            <td>
                                @if($c->formato)
                                    <span class="badge" style="background:#2e7d32; color:#fff;">
                                        {{ ucfirst($c->formato) }}
                                    </span>
                                @else
                                    <span style="color:#a0a09a;">—</span>
                                @endif
                            </td>
                            <td style="color:#a0a09a;">
                                @if(!is_null($c->es_internacional))
                                    {{ $c->es_internacional ? 'Internacional' : 'Nacional' }}
                                @else
                                    @switch($c->ambito ?? null)
                                        @case('local') Local @break
                                        @case('nacional') Nacional @break
                                        @case('internacional') Internacional @break
                                        @default —
                                    @endswitch
                                @endif
                            </td>
                            <td style="color:#a0a09a;">{{ $c->federacion->nombre ?? '—' }}</td>
                            <td style="color:#a0a09a;">{{ $c->division->nombre ?? '—' }}</td>
                            <td style="color:#a0a09a;">{{ $c->confederacion->codigo ?? $c->confederacion->nombre ?? '—' }}</td>
                            <td style="text-align:center;">
                                <div style="display:flex;align-items:center;justify-content:center;gap:6px;">
                                    <button class="accion-btn info" title="Ver detalles"
                                            data-bs-toggle="modal" data-bs-target="#modalShow{{ $c->id }}">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <button class="accion-btn warning" title="Editar"
                                            data-bs-toggle="modal" data-bs-target="#modalEdit{{ $c->id }}">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <a href="{{ route('competiciones.inscripciones.index', $c->id) }}"
                                       class="accion-btn secondary" title="Inscribir equipos">
                                        <i class="bi bi-people-fill"></i>
                                    </a>
                                    <form action="{{ route('competiciones.destroy', $c->id) }}" method="POST" class="d-inline delete-form">
                                        @csrf @method('DELETE')
                                        <button type="button" class="accion-btn danger delete-btn" title="Eliminar">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        {{-- ══════════════════════════════════════════
                             MODAL SHOW
                        ══════════════════════════════════════════ --}}
                        <div class="modal fade" id="modalShow{{ $c->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                <div class="modal-content modal-dark">
                                    <div class="modal-header-custom">
                                        <div style="display:flex;align-items:center;gap:12px;">
                                            <div class="avatar-logo" style="width:56px;height:56px;">
                                                @if($c->imagen)
                                                    <img src="{{ asset('storage/' . $c->imagen) }}" alt="Logo">
                                                @else
                                                    <i class="bi bi-trophy-fill"></i>
                                                @endif
                                            </div>
                                            <div>
                                                <div style="font-weight:600;font-size:1rem;color:#f0f0eb;">{{ $c->nombre }}</div>
                                                <div style="font-size:0.78rem;color:#606060;">
                                                    {{ $c->temporada ?? 'Sin temporada' }}
                                                </div>
                                            </div>
                                        </div>
                                        <button type="button" class="modal-close-btn" data-bs-dismiss="modal">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </div>
                                    <div class="modal-body-custom">
                                        <div class="info-row">
                                            <span class="info-lbl"><i class="bi bi-tag"></i> Nombre</span>
                                            <span class="info-val">{{ $c->nombre }}</span>
                                        </div>
                                        <div class="info-row">
                                            <span class="info-lbl"><i class="bi bi-calendar-week"></i> Temporada</span>
                                            <span class="info-val">{{ $c->temporada ?? '—' }}</span>
                                        </div>
                                        <div class="info-row">
                                            <span class="info-lbl"><i class="bi bi-grid"></i> Formato</span>
                                            <span class="info-val">{{ ucfirst($c->formato ?? '—') }}</span>
                                        </div>
                                        <div class="info-row">
                                            <span class="info-lbl"><i class="bi bi-globe2"></i> Ámbito</span>
                                            <span class="info-val">
                                                @if(!is_null($c->es_internacional))
                                                    {{ $c->es_internacional ? 'Internacional' : 'Nacional' }}
                                                @else
                                                    @switch($c->ambito ?? null)
                                                        @case('local') Local @break
                                                        @case('nacional') Nacional @break
                                                        @case('internacional') Internacional @break
                                                        @default —
                                                    @endswitch
                                                @endif
                                            </span>
                                        </div>
                                        <div class="info-row">
                                            <span class="info-lbl"><i class="bi bi-flag-fill"></i> Federación</span>
                                            <span class="info-val">{{ $c->federacion->nombre ?? '—' }}</span>
                                        </div>
                                        <div class="info-row">
                                            <span class="info-lbl"><i class="bi bi-diagram-3"></i> División</span>
                                            <span class="info-val">{{ $c->division->nombre ?? '—' }}</span>
                                        </div>
                                        <div class="info-row">
                                            <span class="info-lbl"><i class="bi bi-continents"></i> Confederación</span>
                                            <span class="info-val">{{ $c->confederacion->codigo ?? $c->confederacion->nombre ?? '—' }}</span>
                                        </div>
                                        <div class="info-row">
                                            <span class="info-lbl"><i class="bi bi-sort-numeric-down"></i> Nivel mínimo</span>
                                            <span class="info-val">{{ $c->nivel_minimo ?? '—' }}</span>
                                        </div>
                                        <div class="info-row">
                                            <span class="info-lbl"><i class="bi bi-sort-numeric-up"></i> Nivel máximo</span>
                                            <span class="info-val">{{ $c->nivel_maximo ?? '—' }}</span>
                                        </div>
                                        <div class="info-row">
                                            <span class="info-lbl"><i class="bi bi-calendar"></i> Creado</span>
                                            <span class="info-val">{{ $c->created_at->format('d/m/Y H:i') }}</span>
                                        </div>
                                        @if($c->updated_at)
                                        <div class="info-row" style="border:none;">
                                            <span class="info-lbl"><i class="bi bi-clock-history"></i> Actualizado</span>
                                            <span class="info-val">{{ $c->updated_at->format('d/m/Y H:i') }}</span>
                                        </div>
                                        @endif
                                    </div>
                                    <div class="modal-footer-custom">
                                        <button class="btn-modal-sec" data-bs-dismiss="modal">Cerrar</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- ══════════════════════════════════════════
                             MODAL EDIT
                        ══════════════════════════════════════════ --}}
                        <div class="modal fade" id="modalEdit{{ $c->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                <div class="modal-content modal-dark">
                                    <div class="modal-header-custom" style="background:rgba(234,179,8,0.08);border-bottom-color:rgba(234,179,8,0.15);">
                                        <div style="display:flex;align-items:center;gap:10px;">
                                            <i class="bi bi-pencil-square" style="color:#fde047;"></i>
                                            <span style="font-weight:600;color:#f0f0eb;">Editar Competición</span>
                                        </div>
                                        <button type="button" class="modal-close-btn" data-bs-dismiss="modal">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </div>
                                    <form action="{{ route('competiciones.update', $c->id) }}" method="POST" enctype="multipart/form-data">
                                        @csrf @method('PUT')
                                        <div class="modal-body-custom">
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label class="form-label-custom">Nombre</label>
                                                    <input type="text" name="nombre" class="form-input-custom" value="{{ $c->nombre }}" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label-custom">Temporada</label>
                                                    <input type="text" name="temporada" class="form-input-custom" value="{{ $c->temporada }}" placeholder="Ej: 23/24">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label-custom">Formato</label>
                                                    <select name="formato" class="form-input-custom" required>
                                                        <option value="liga" {{ $c->formato === 'liga' ? 'selected' : '' }}>Liga</option>
                                                        <option value="copa" {{ $c->formato === 'copa' ? 'selected' : '' }}>Copa</option>
                                                        <option value="champions" {{ $c->formato === 'champions' ? 'selected' : '' }}>Champions</option>
                                                        <option value="grupos" {{ $c->formato === 'grupos' ? 'selected' : '' }}>Fase de grupos</option>
                                                        <option value="eliminacion" {{ $c->formato === 'eliminacion' ? 'selected' : '' }}>Eliminación directa</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label-custom">Ámbito</label>
                                                    <select name="es_internacional" class="form-input-custom">
                                                        <option value="0" {{ !$c->es_internacional ? 'selected' : '' }}>Nacional</option>
                                                        <option value="1" {{ $c->es_internacional ? 'selected' : '' }}>Internacional</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label-custom">Federación</label>
                                                    <select name="federacion_id" class="form-input-custom select-federacion">
                                                        <option value="">— Seleccionar federación —</option>
                                                        @foreach($federaciones as $f)
                                                            <option value="{{ $f->id }}" {{ old('federacion_id', $c->federacion_id) == $f->id ? 'selected' : '' }}>
                                                                {{ $f->nombre }} @if($f->sigla) ({{ $f->sigla }}) @endif
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label-custom">División</label>
                                                    <select name="division_id" class="form-input-custom select-division">
                                                        <option value="">— Seleccionar división —</option>
                                                        @foreach($divisiones as $d)
                                                            <option value="{{ $d->id }}" data-federacion="{{ $d->federacion_id }}" {{ old('division_id', $c->division_id) == $d->id ? 'selected' : '' }}>
                                                                {{ $d->nombre }} @if($d->federacion) ({{ $d->federacion->sigla ?? $d->federacion->nombre }}) @endif
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label-custom">Confederación</label>
                                                    <select name="confederacion_id" class="form-input-custom">
                                                        <option value="">— Ninguna —</option>
                                                        @foreach($confederaciones as $conf)
                                                            <option value="{{ $conf->id }}" {{ old('confederacion_id', $c->confederacion_id) == $conf->id ? 'selected' : '' }}>
                                                                {{ $conf->nombre }} ({{ $conf->codigo }})
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="form-label-custom">Nivel mínimo</label>
                                                    <input type="number" name="nivel_minimo" class="form-input-custom" min="1" max="10" value="{{ $c->nivel_minimo }}">
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="form-label-custom">Nivel máximo</label>
                                                    <input type="number" name="nivel_maximo" class="form-input-custom" min="1" max="10" value="{{ $c->nivel_maximo }}">
                                                </div>
                                                <div class="col-12">
                                                    <label class="form-label-custom">Imagen actual</label>
                                                    <div class="mb-2">
                                                        @if($c->imagen)
                                                            <div class="avatar-logo" style="width:80px;height:80px;">
                                                                <img src="{{ asset('storage/' . $c->imagen) }}" alt="Logo">
                                                            </div>
                                                        @else
                                                            <span class="text-muted">Sin imagen</span>
                                                        @endif
                                                    </div>
                                                    <label class="form-label-custom">Subir nueva imagen</label>
                                                    <input type="file" name="imagen" class="form-input-custom" accept="image/*">
                                                    <div class="small text-muted mt-1">Deja vacío si no deseas cambiarla.</div>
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

                    @empty
                        <tr>
                            <td colspan="9" style="padding:2rem; text-align:center; color:#606060;">
                                <i class="bi bi-inbox" style="font-size:2rem; display:block; margin-bottom:0.5rem;"></i>
                                No hay competiciones registradas
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    {{-- ══════════════════════════════════════════
         MODAL CREATE
    ══════════════════════════════════════════ --}}
    <div class="modal fade" id="modalCreateCompeticion" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content modal-dark">
                <div class="modal-header-custom" style="background:rgba(26,122,60,0.08);border-bottom-color:rgba(26,122,60,0.2);">
                    <div style="display:flex;align-items:center;gap:10px;">
                        <i class="bi bi-trophy-fill" style="color:#23a352;"></i>
                        <span style="font-weight:600;color:#f0f0eb;">Registrar Nueva Competición</span>
                    </div>
                    <button type="button" class="modal-close-btn" data-bs-dismiss="modal">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
                <form action="{{ route('competiciones.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body-custom">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label-custom">Nombre</label>
                                <input type="text" name="nombre" class="form-input-custom" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Temporada</label>
                                <input type="text" name="temporada" class="form-input-custom" placeholder="Ej: 23/24">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Formato</label>
                                <select name="formato" class="form-input-custom" required>
                                    <option value="liga">Liga</option>
                                    <option value="copa">Copa</option>
                                    <option value="champions">Champions</option>
                                    <option value="grupos">Fase de grupos</option>
                                    <option value="eliminacion">Eliminación directa</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Ámbito</label>
                                <select name="es_internacional" class="form-input-custom">
                                    <option value="0" selected>Nacional</option>
                                    <option value="1">Internacional</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Federación</label>
                                <select name="federacion_id" class="form-input-custom select-federacion">
                                    <option value="">— Seleccionar federación —</option>
                                    @foreach($federaciones as $f)
                                        <option value="{{ $f->id }}">{{ $f->nombre }} @if($f->sigla) ({{ $f->sigla }}) @endif</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">División</label>
                                <select name="division_id" class="form-input-custom select-division">
                                    <option value="">— Seleccionar división —</option>
                                    @foreach($divisiones as $d)
                                        <option value="{{ $d->id }}" data-federacion="{{ $d->federacion_id }}">
                                            {{ $d->nombre }} @if($d->federacion) ({{ $d->federacion->sigla ?? $d->federacion->nombre }}) @endif
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Confederación</label>
                                <select name="confederacion_id" class="form-input-custom">
                                    <option value="">— Ninguna —</option>
                                    @foreach($confederaciones as $conf)
                                        <option value="{{ $conf->id }}">{{ $conf->nombre }} ({{ $conf->codigo }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label-custom">Nivel mínimo</label>
                                <input type="number" name="nivel_minimo" class="form-input-custom" min="1" max="10">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label-custom">Nivel máximo</label>
                                <input type="number" name="nivel_maximo" class="form-input-custom" min="1" max="10">
                            </div>
                            <div class="col-12">
                                <label class="form-label-custom">Imagen de la competición</label>
                                <input type="file" name="imagen" class="form-input-custom" accept="image/*">
                                <div class="small text-muted mt-1">Formatos: JPG, PNG, GIF. Máx. 2MB.</div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer-custom">
                        <button type="button" class="btn-modal-sec" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn-modal-pri">Guardar competición</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('styles')
    <style>
        /* ── Botón nuevo (idéntico a otros módulos) ───────────── */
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

        /* ── Tabla oscura ─────────────────────────────────────── */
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

        /* ── Avatar para logo (cuadrado redondeado) ────────────── */
        .avatar-logo {
            width: 56px;
            height: 56px;
            border-radius: 12px;
            background: #1e1e1e;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            color: #a0a09a;
            border: 1px solid rgba(255,255,255,0.1);
            overflow: hidden;
            margin: 0 auto;
        }
        .avatar-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        /* ── Botones de acción ─────────────────────────────────── */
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
            text-decoration: none;
        }
        .accion-btn.info:hover    { background: rgba(37,99,235,0.15); border-color: rgba(37,99,235,0.3); color: #60a5fa; }
        .accion-btn.warning:hover { background: rgba(234,179,8,0.15); border-color: rgba(234,179,8,0.3); color: #fde047; }
        .accion-btn.danger:hover  { background: rgba(220,38,38,0.15); border-color: rgba(220,38,38,0.3); color: #f87171; }
        .accion-btn.secondary:hover { background: rgba(255,255,255,0.1); border-color: rgba(255,255,255,0.2); color: #a0a09a; }

        /* ── Modales oscuros ───────────────────────────────────── */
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
        // Eliminar competición con confirmación oscura
        document.querySelectorAll('.delete-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const form = this.closest('form');
                const row = this.closest('tr');
                const nombre = row.querySelector('td:nth-child(2) span')?.innerText || 'esta competición';
                Swal.fire({
                    title: '¿Eliminar competición?',
                    html: `Estás a punto de eliminar <strong>${nombre}</strong><br><span style="color:#f87171;">Esta acción no se puede deshacer.</span>`,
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
                            text: 'Eliminando competición',
                            allowOutsideClick: false,
                            background: '#161616',
                            didOpen: () => Swal.showLoading()
                        });
                        form.submit();
                    }
                });
            });
        });

        // Filtro federación → división
        function filtrarDivisionesPorFederacion(fedSelect) {
            const federacionId = fedSelect.value;
            const container = fedSelect.closest('.modal-content') || document;
            const divisionSelect = container.querySelector('.select-division');
            if (!divisionSelect) return;
            const currentValue = divisionSelect.value;
            Array.from(divisionSelect.options).forEach(opt => {
                if (!opt.value) {
                    opt.hidden = false;
                    opt.disabled = false;
                    return;
                }
                const optFed = opt.getAttribute('data-federacion');
                if (!federacionId) {
                    opt.hidden = true;
                    opt.disabled = true;
                } else {
                    opt.hidden = optFed !== federacionId;
                    opt.disabled = optFed !== federacionId;
                }
            });
            const selectedOption = divisionSelect.querySelector(`option[value="${currentValue}"]`);
            if (!selectedOption || selectedOption.disabled) divisionSelect.value = '';
        }

        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.select-federacion').forEach(fedSelect => {
                filtrarDivisionesPorFederacion(fedSelect);
                fedSelect.addEventListener('change', function () { filtrarDivisionesPorFederacion(this); });
            });
        });
    </script>
    @endpush
</x-app-layout>