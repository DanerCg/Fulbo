<x-app-layout>
    <x-slot name="header">
        <h2 class="fw-bold text-white">
            <i class="bi bi-people-fill me-2"></i> Equipos
        </h2>
    </x-slot>

    <div class="container-fluid">

        {{-- ALERTAS --}}
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show border-0 mb-4" role="alert"
                 style="background:rgba(220,38,38,0.1);border-left:3px solid #dc2626 !important;color:#fca5a5;">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                No puedes registrar un equipo con el mismo nombre, ciudad, entrenador y federación.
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

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 mb-4" role="alert"
                 style="background:rgba(220,38,38,0.1);border-left:3px solid #dc2626 !important;color:#fca5a5;">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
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
                    Gestión de Equipos
                    <span style="background:rgba(255,255,255,0.07);border:1px solid rgba(255,255,255,0.1);
                                 color:#a0a09a;font-size:0.75rem;font-weight:400;
                                 padding:2px 10px;border-radius:100px;margin-left:8px;">
                        {{ $equipos->count() }} registros
                    </span>
                </div>
            </div>
            <button type="button" class="btn-nuevo" data-bs-toggle="modal" data-bs-target="#modalCreateEquipo">
                <i class="bi bi-plus-lg"></i> Nuevo Equipo
            </button>
        </div>

        {{-- TABLA --}}
        <div class="tabla-card">
            <table class="tabla-moderna">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Logo</th>
                        <th>Nombre</th>
                        <th>Ciudad</th>
                        <th>Entrenador</th>
                        <th>Federación</th>
                        <th>División</th>
                        <th style="text-align:center;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($equipos as $e)
                        <tr>
                            <td style="color:#606060;font-size:0.8rem;">{{ $e->id }}</td>
                            <td style="text-align:center;">
                                <div class="avatar-logo" style="border-radius:50%;">
                                    @if($e->logo)
                                        <img src="{{ asset('storage/' . $e->logo) }}" alt="Logo" style="object-fit:cover;">
                                    @else
                                        <i class="bi bi-shield-fill"></i>
                                    @endif
                                </div>
                            </td>
                            <td><span style="font-weight:500;color:#f0f0eb;">{{ $e->nombre }}</span></td>
                            <td style="color:#a0a09a;">{{ $e->ciudad ?? '—' }}</td>
                            <td style="color:#a0a09a;">{{ $e->entrenador ?? '—' }}</td>
                            <td style="color:#a0a09a;">{{ $e->federacion->nombre ?? '—' }}</td>
                            <td style="color:#a0a09a;">{{ $e->division->nombre ?? '—' }}</td>
                            <td style="text-align:center;">
                                <div style="display:flex;align-items:center;justify-content:center;gap:6px;">
                                    <button class="accion-btn info" title="Ver detalles"
                                            data-bs-toggle="modal" data-bs-target="#modalShow{{ $e->id }}">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <button class="accion-btn warning" title="Editar"
                                            data-bs-toggle="modal" data-bs-target="#modalEdit{{ $e->id }}">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="{{ route('equipos.destroy', $e->id) }}" method="POST" class="d-inline delete-form">
                                        @csrf @method('DELETE')
                                        <button type="button" class="accion-btn danger delete-btn" title="Eliminar">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        {{-- ══════════════════════════════════════════
                             MODAL SHOW EQUIPO (con plantilla)
                        ══════════════════════════════════════════ --}}
                        <div class="modal fade" id="modalShow{{ $e->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-xl modal-dialog-centered">
                                <div class="modal-content modal-dark">
                                    {{-- HEADER --}}
                                    <div class="modal-header-custom" style="background:linear-gradient(135deg, #14532d, #1a7a3c); border-bottom:none;">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="avatar-logo lg" style="border-radius:50%; background:#fff;">
                                                @if($e->logo)
                                                    <img src="{{ asset('storage/' . $e->logo) }}" alt="Logo" style="object-fit:cover;">
                                                @else
                                                    <i class="bi bi-shield-fill" style="color:#1a7a3c;"></i>
                                                @endif
                                            </div>
                                            <div>
                                                <div class="modal-title fw-bold" style="font-size:1.2rem; color:#f0f0eb;">
                                                    {{ $e->nombre }}
                                                </div>
                                                <div class="small" style="color:#a0a09a;">
                                                    {{ $e->ciudad ?? 'Ciudad no especificada' }} ·
                                                    Entrenador: <strong>{{ $e->entrenador ?? 'Sin asignar' }}</strong>
                                                </div>
                                            </div>
                                        </div>
                                        <button type="button" class="modal-close-btn" data-bs-dismiss="modal">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </div>

                                    {{-- BODY --}}
                                    <div class="modal-body-custom">
                                        <div class="row g-4">
                                            {{-- INFO GENERAL --}}
                                            <div class="col-md-4">
                                                <div class="info-card">
                                                    <h6 class="fw-bold text-uppercase small" style="color:#a0a09a; letter-spacing:0.05em;">Información del club</h6>
                                                    <div class="info-row">
                                                        <span class="info-lbl"><i class="bi bi-flag-fill"></i> Federación</span>
                                                        <span class="info-val">{{ $e->federacion->nombre ?? '—' }}</span>
                                                    </div>
                                                    <div class="info-row">
                                                        <span class="info-lbl"><i class="bi bi-diagram-3"></i> División</span>
                                                        <span class="info-val">{{ $e->division->nombre ?? '—' }}</span>
                                                    </div>
                                                    <div class="info-row">
                                                        <span class="info-lbl"><i class="bi bi-calendar"></i> Creado</span>
                                                        <span class="info-val">{{ $e->created_at?->format('d/m/Y H:i') ?? '—' }}</span>
                                                    </div>
                                                    <div class="mt-4 pt-2">
                                                        <a href="{{ route('equipos.exportar-plantilla', $e->id) }}" class="btn-modal-pri w-100" style="background:#2e7d32; justify-content:center;">
                                                            <i class="bi bi-download me-2"></i> Exportar Plantilla
                                                        </a>
                                                        <small class="text-muted d-block mt-2 text-center">Descargará un ZIP con Excel + carpeta de fotos</small>
                                                    </div>
                                                    <div class="mt-3">
                                                        <button type="button" class="btn-modal-pri w-100" style="background:#2563eb; justify-content:center;"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#modalImportar{{ $e->id }}"
                                                                data-bs-dismiss="modal">
                                                            <i class="bi bi-upload me-2"></i> Importar Plantilla
                                                        </button>
                                                    </div>
                                                    <p class="small text-muted mt-3">Vista resumida del club y plantilla por líneas.</p>
                                                </div>
                                            </div>

                                            {{-- PLANTILLA ORDENADA POR LÍNEAS --}}
                                            <div class="col-md-8">
                                                @php
                                                    $plantilla = [
                                                        'Porteros'   => $e->jugadores->filter(fn($j) => in_array($j->tipo_jugador_id, [12])),
                                                        'Defensas'   => $e->jugadores->filter(fn($j) => in_array($j->tipo_jugador_id, [3,5,6])),
                                                        'Mediocampo' => $e->jugadores->filter(fn($j) => in_array($j->tipo_jugador_id, [8,9,10,11])),
                                                        'Delanteros' => $e->jugadores->filter(fn($j) => in_array($j->tipo_jugador_id, [2,4,7])),
                                                    ];
                                                @endphp

                                                @foreach($plantilla as $lineaNombre => $jugadoresLinea)
                                                    <div class="plantilla-bloque">
                                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                                            <h6 class="mb-0 fw-bold text-uppercase small" style="color:#a0a09a;">{{ $lineaNombre }}</h6>
                                                            <span class="badge" style="background:#1e1e1e; color:#a0a09a;">{{ $jugadoresLinea->count() }} jugador{{ $jugadoresLinea->count() === 1 ? '' : 'es' }}</span>
                                                        </div>

                                                        @if($jugadoresLinea->isEmpty())
                                                            <p class="text-muted small fst-italic">Sin jugadores asignados en esta línea.</p>
                                                        @else
                                                            <div class="row g-3">
                                                                @foreach($jugadoresLinea as $j)
                                                                    <div class="col-md-6 col-lg-4">
                                                                        <div class="player-card">
                                                                            <div class="player-avatar">
                                                                                @if(!empty($j->foto))
                                                                                    <img src="{{ asset('storage/' . $j->foto) }}" alt="{{ $j->nombre }}" class="player-avatar-img">
                                                                                @else
                                                                                    <div class="player-avatar-placeholder">{{ strtoupper(mb_substr($j->nombre, 0, 1)) }}</div>
                                                                                @endif
                                                                            </div>
                                                                            <div class="player-info">
                                                                                <div class="player-name">{{ $j->nombre }} {{ $j->apellido }}</div>
                                                                                <div class="player-position">{{ $j->tipo->nombre ?? '—' }}</div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        @endif
                                                    </div>
                                                @endforeach

                                                @php
                                                    $idsAgrupados = collect($plantilla)->flatten()->pluck('id')->all();
                                                    $otros = $e->jugadores->whereNotIn('id', $idsAgrupados);
                                                @endphp
                                                @if($otros->count())
                                                    <div class="plantilla-bloque">
                                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                                            <h6 class="mb-0 fw-bold text-uppercase small" style="color:#a0a09a;">Otros roles</h6>
                                                            <span class="badge" style="background:#1e1e1e; color:#a0a09a;">{{ $otros->count() }}</span>
                                                        </div>
                                                        <div class="row g-3">
                                                            @foreach($otros as $j)
                                                                <div class="col-md-6 col-lg-4">
                                                                    <div class="player-card">
                                                                        <div class="player-avatar">
                                                                            @if(!empty($j->foto))
                                                                                <img src="{{ asset('storage/' . $j->foto) }}" alt="{{ $j->nombre }}" class="player-avatar-img">
                                                                            @else
                                                                                <div class="player-avatar-placeholder">{{ strtoupper(mb_substr($j->nombre, 0, 1)) }}</div>
                                                                            @endif
                                                                        </div>
                                                                        <div class="player-info">
                                                                            <div class="player-name">{{ $j->nombre }} {{ $j->apellido }}</div>
                                                                            <div class="player-position">{{ $j->tipo->nombre ?? '—' }}</div>
                                                                        </div>
                                                                    </div>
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

                        {{-- ══════════════════════════════════════════
                             MODAL EDIT EQUIPO
                        ══════════════════════════════════════════ --}}
                        <div class="modal fade" id="modalEdit{{ $e->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content modal-dark">
                                    <div class="modal-header-custom" style="background:rgba(234,179,8,0.08);border-bottom-color:rgba(234,179,8,0.15);">
                                        <div style="display:flex;align-items:center;gap:10px;">
                                            <i class="bi bi-pencil-square" style="color:#fde047;"></i>
                                            <span style="font-weight:600;color:#f0f0eb;">Editar Equipo</span>
                                        </div>
                                        <button type="button" class="modal-close-btn" data-bs-dismiss="modal">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </div>
                                    <form action="{{ route('equipos.update', $e->id) }}" method="POST" enctype="multipart/form-data">
                                        @csrf @method('PUT')
                                        <div class="modal-body-custom">
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label class="form-label-custom">Nombre</label>
                                                    <input type="text" name="nombre" class="form-input-custom" value="{{ old('nombre', $e->nombre) }}" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label-custom">Ciudad</label>
                                                    <input type="text" name="ciudad" class="form-input-custom" value="{{ old('ciudad', $e->ciudad) }}">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label-custom">Entrenador</label>
                                                    <input type="text" name="entrenador" class="form-input-custom" value="{{ old('entrenador', $e->entrenador) }}">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label-custom">Federación</label>
                                                    <select name="federacion_id" class="form-input-custom select-federacion">
                                                        <option value="">— Seleccionar federación —</option>
                                                        @foreach($federaciones as $f)
                                                            <option value="{{ $f->id }}" {{ old('federacion_id', $e->federacion_id) == $f->id ? 'selected' : '' }}>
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
                                                            <option value="{{ $d->id }}" data-federacion="{{ $d->federacion_id }}" {{ old('division_id', $e->division_id) == $d->id ? 'selected' : '' }}>
                                                                {{ $d->nombre }} @if($d->federacion) ({{ $d->federacion->sigla ?? $d->federacion->nombre }}) @endif
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label-custom">Logo actual</label>
                                                    @if($e->logo)
                                                        <div class="avatar-logo" style="width:60px;height:60px;border-radius:50%;">
                                                            <img src="{{ asset('storage/' . $e->logo) }}" alt="Logo" style="object-fit:cover;">
                                                        </div>
                                                    @else
                                                        <span class="text-muted">Sin logo</span>
                                                    @endif
                                                </div>
                                                <div class="col-12">
                                                    <label class="form-label-custom">Actualizar logo</label>
                                                    <input type="file" name="logo" class="form-input-custom" accept="image/*">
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

                        {{-- ══════════════════════════════════════════
                             MODAL IMPORTAR PLANTILLA
                             CORRECCIÓN: IDs agregados a los inputs
                             (excelFile{{ $e->id }}, zipFile{{ $e->id }},
                              btnImportar{{ $e->id }})
                        ══════════════════════════════════════════ --}}
                        <div class="modal fade" id="modalImportar{{ $e->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content modal-dark">
                                    <div class="modal-header-custom" style="background:rgba(37,99,235,0.08);border-bottom-color:rgba(37,99,235,0.2);">
                                        <div style="display:flex;align-items:center;gap:10px;">
                                            <i class="bi bi-upload" style="color:#60a5fa;"></i>
                                            <span style="font-weight:600;color:#f0f0eb;">Importar Plantilla — {{ $e->nombre }}</span>
                                        </div>
                                        <button type="button" class="modal-close-btn" data-bs-dismiss="modal">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </div>
                                    <form action="{{ route('equipos.importar-plantilla', $e->id) }}" method="POST" enctype="multipart/form-data" id="formImportar{{ $e->id }}">
                                        @csrf
                                        <div class="modal-body-custom">
                                            <div class="alert" style="background:rgba(37,99,235,0.1); border-left:3px solid #2563eb; border-radius:8px; padding:12px;">
                                                <h6 class="fw-bold" style="color:#60a5fa;"><i class="bi bi-info-circle me-2"></i>Pasos para importar:</h6>
                                                <ol class="mb-0" style="color:#a0a09a;">
                                                    <li>Suba el archivo Excel (.xlsx) que llenó</li>
                                                    <li>Suba el archivo ZIP con las fotos (opcional)</li>
                                                    <li>El sistema procesará los datos automáticamente</li>
                                                </ol>
                                            </div>

                                            <div class="mb-3 mt-3">
                                                <label class="form-label-custom">
                                                    Archivo Excel (.xlsx) <span class="text-danger">*</span>
                                                </label>
                                                {{-- ✅ FIX: id="excelFile{{ $e->id }}" agregado --}}
                                                <input type="file"
                                                       name="excel"
                                                       id="excelFile{{ $e->id }}"
                                                       class="form-input-custom"
                                                       accept=".xlsx,.xls"
                                                       required>
                                                <div class="small text-muted mt-1">Hoja "JUGADORES" llena</div>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label-custom">Archivo ZIP con fotos (opcional)</label>
                                                {{-- ✅ FIX: id="zipFile{{ $e->id }}" agregado --}}
                                                <input type="file"
                                                       name="fotos"
                                                       id="zipFile{{ $e->id }}"
                                                       class="form-input-custom"
                                                       accept=".zip">
                                                <div class="small text-muted mt-1">Carpeta "fotos/" dentro del ZIP</div>
                                            </div>

                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="sobreescribir"
                                                       id="sobreescribir{{ $e->id }}" value="1"
                                                       style="background:#1e1e1e; border-color:rgba(255,255,255,0.1);">
                                                <label class="form-check-label" style="color:#a0a09a;" for="sobreescribir{{ $e->id }}">
                                                    Sobreescribir jugadores existentes con los mismos nombres
                                                </label>
                                            </div>
                                        </div>
                                        <div class="modal-footer-custom">
                                            <button type="button" class="btn-modal-sec" data-bs-dismiss="modal">Cancelar</button>
                                            {{-- ✅ FIX: id="btnImportar{{ $e->id }}" agregado --}}
                                            <button type="submit"
                                                    id="btnImportar{{ $e->id }}"
                                                    class="btn-modal-pri"
                                                    style="background:#2563eb;">
                                                <i class="bi bi-upload me-2"></i> Importar
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                    @empty
                        <tr>
                            <td colspan="8" style="padding:2rem; text-align:center; color:#606060;">
                                <i class="bi bi-inbox" style="font-size:2rem; display:block; margin-bottom:0.5rem;"></i>
                                No hay equipos registrados
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINACIÓN (si existe) --}}
        @if(method_exists($equipos, 'links'))
            <div class="mt-4">
                {{ $equipos->links() }}
            </div>
        @endif

    </div>

    {{-- ══════════════════════════════════════════
         MODAL CREATE EQUIPO
    ══════════════════════════════════════════ --}}
    <div class="modal fade" id="modalCreateEquipo" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-dark">
                <div class="modal-header-custom" style="background:rgba(26,122,60,0.08);border-bottom-color:rgba(26,122,60,0.2);">
                    <div style="display:flex;align-items:center;gap:10px;">
                        <i class="bi bi-shield-plus" style="color:#23a352;"></i>
                        <span style="font-weight:600;color:#f0f0eb;">Registrar Nuevo Equipo</span>
                    </div>
                    <button type="button" class="modal-close-btn" data-bs-dismiss="modal">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
                <form action="{{ route('equipos.store') }}" method="POST" enctype="multipart/form-data" id="formCreateEquipo">
                    @csrf
                    <div class="modal-body-custom">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label-custom">Nombre</label>
                                <input type="text" name="nombre" class="form-input-custom" placeholder="Ej: FC Barcelona" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Ciudad</label>
                                <input type="text" name="ciudad" class="form-input-custom" placeholder="Ej: Barcelona">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Entrenador</label>
                                <input type="text" name="entrenador" class="form-input-custom" placeholder="Ej: Hansi Flick">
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
                                <label class="form-label-custom">Logo</label>
                                <input type="file" name="logo" class="form-input-custom" accept="image/*">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer-custom">
                        <button type="button" class="btn-modal-sec" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn-modal-pri">Guardar equipo</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('styles')
    <style>
        /* ── Botón nuevo ───────────────────────────────────────── */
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

        /* ── Tabla ─────────────────────────────────────────────── */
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

        /* ── Avatar para logo (circular) ───────────────────────── */
        .avatar-logo {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            background: #1e1e1e;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            color: #a0a09a;
            border: 1px solid rgba(255,255,255,0.1);
            overflow: hidden;
            margin: 0 auto;
        }
        .avatar-logo.lg {
            width: 56px;
            height: 56px;
            font-size: 1.8rem;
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
        }
        .accion-btn.info:hover    { background: rgba(37,99,235,0.15); border-color: rgba(37,99,235,0.3); color: #60a5fa; }
        .accion-btn.warning:hover { background: rgba(234,179,8,0.15); border-color: rgba(234,179,8,0.3); color: #fde047; }
        .accion-btn.danger:hover  { background: rgba(220,38,38,0.15); border-color: rgba(220,38,38,0.3); color: #f87171; }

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

        /* Tarjeta de información en modal show */
        .info-card {
            background: #1e1e1e;
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 12px;
            padding: 1rem;
        }

        /* Bloques de plantilla */
        .plantilla-bloque {
            margin-bottom: 1.5rem;
        }
        .plantilla-bloque + .plantilla-bloque {
            border-top: 1px dashed rgba(255,255,255,0.1);
            padding-top: 1rem;
        }

        /* Tarjeta de jugador */
        .player-card {
            display: flex;
            gap: 0.75rem;
            padding: 0.6rem 0.75rem;
            border-radius: 0.75rem;
            background: #1e1e1e;
            border: 1px solid rgba(255,255,255,0.06);
            align-items: center;
        }
        .player-avatar { flex-shrink: 0; }
        .player-avatar-img {
            width: 42px; height: 42px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #2e7d32;
        }
        .player-avatar-placeholder {
            width: 42px; height: 42px;
            border-radius: 50%;
            background: #2e7d32;
            color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700;
        }
        .player-info { min-width: 0; }
        .player-name {
            font-weight: 600;
            font-size: 0.9rem;
            color: #f0f0eb;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .player-position { font-size: 0.75rem; color: #a0a09a; }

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
            -webkit-appearance: none;
        }
        .form-input-custom:focus {
            outline: none;
            border-color: #1a7a3c;
            box-shadow: 0 0 0 3px rgba(26,122,60,0.2);
        }
        .form-input-custom::placeholder { color: #3a3a3a; }
        .form-input-custom[type="file"] { padding: 0.4rem 0.85rem; }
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
            text-decoration: none;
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

        /* Paginación personalizada */
        .pagination { justify-content: center; }
        .pagination .page-link {
            background: #1e1e1e;
            border-color: rgba(255,255,255,0.1);
            color: #a0a09a;
        }
        .pagination .page-item.active .page-link {
            background: #1a7a3c;
            border-color: #1a7a3c;
            color: #fff;
        }
        .pagination .page-link:hover {
            background: #2e2e2e;
            color: #f0f0eb;
        }
    </style>
    @endpush

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Eliminar equipo con confirmación
        document.querySelectorAll('.delete-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                const form   = this.closest('form');
                const row    = this.closest('tr');
                const nombre = row.querySelector('td:nth-child(3) span')?.innerText || 'este equipo';
                Swal.fire({
                    title: '¿Eliminar equipo?',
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
                            text: 'Eliminando equipo',
                            allowOutsideClick: false,
                            background: '#161616',
                            didOpen: () => Swal.showLoading()
                        });
                        form.submit();
                    }
                });
            });
        });

        // Reabrir modal de creación si hubo errores de validación
        @if ($errors->any())
            document.addEventListener('DOMContentLoaded', function () {
                new bootstrap.Modal(document.getElementById('modalCreateEquipo')).show();
            });
        @endif

        // Filtro federación → división
        function filtrarDivisionesPorFederacion(fedSelect) {
            const federacionId   = fedSelect.value;
            const container      = fedSelect.closest('.modal-content') || document;
            const divisionSelect = container.querySelector('.select-division');
            if (!divisionSelect) return;
            const currentValue = divisionSelect.value;
            Array.from(divisionSelect.options).forEach(opt => {
                if (!opt.value) { opt.hidden = false; opt.disabled = false; return; }
                const optFed = opt.getAttribute('data-federacion');
                if (!federacionId) {
                    opt.hidden = true; opt.disabled = true;
                } else {
                    opt.hidden   = optFed !== federacionId;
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

        // ✅ Validación + confirmación de importación (IDs corregidos)
        @foreach($equipos as $e)
        (function () {
            const form = document.getElementById('formImportar{{ $e->id }}');
            if (!form) return;

            form.addEventListener('submit', function (e) {
                e.preventDefault();

                const excelFile = document.getElementById('excelFile{{ $e->id }}');
                const zipFile   = document.getElementById('zipFile{{ $e->id }}');
                const btnImport = document.getElementById('btnImportar{{ $e->id }}');

                // Validar Excel
                if (!excelFile || !excelFile.files.length) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Archivo requerido',
                        text: 'Selecciona un archivo Excel (.xlsx o .xls)',
                        background: '#161616',
                        color: '#f0f0eb',
                        confirmButtonColor: '#2563eb'
                    });
                    return;
                }

                const fileName = excelFile.files[0].name.toLowerCase();
                if (!fileName.endsWith('.xlsx') && !fileName.endsWith('.xls')) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Formato incorrecto',
                        text: 'El archivo debe ser Excel (.xlsx o .xls)',
                        background: '#161616',
                        color: '#f0f0eb',
                        confirmButtonColor: '#2563eb'
                    });
                    return;
                }

                // Validar ZIP (opcional)
                if (zipFile && zipFile.files.length > 0) {
                    if (!zipFile.files[0].name.toLowerCase().endsWith('.zip')) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Formato ZIP incorrecto',
                            text: 'El archivo de fotos debe ser un ZIP',
                            background: '#161616',
                            color: '#f0f0eb',
                            confirmButtonColor: '#2563eb'
                        });
                        return;
                    }
                }

                // Confirmación final
                Swal.fire({
                    title: '¿Importar plantilla?',
                    html: `Se importarán los jugadores al equipo <strong>{{ $e->nombre }}</strong><br><small style="color:#a0a09a;">Asegúrate de que los tipos de jugador coincidan con la guía.</small>`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, importar',
                    cancelButtonText: 'Cancelar',
                    background: '#161616',
                    color: '#f0f0eb',
                    confirmButtonColor: '#2563eb',
                    cancelButtonColor: '#2e2e2e',
                }).then(result => {
                    if (result.isConfirmed) {
                        if (btnImport) {
                            btnImport.innerHTML = '<i class="bi bi-hourglass-split me-2"></i> Procesando...';
                            btnImport.disabled  = true;
                        }
                        form.submit();
                    }
                });
            });
        })();
        @endforeach
    </script>
    @endpush
</x-app-layout>