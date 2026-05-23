<x-app-layout>
    <x-slot name="header">
        <h2 class="fw-bold text-white">
            <i class="bi bi-flag-fill me-2"></i> Federaciones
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
                    Gestión de Federaciones
                    <span style="background:rgba(255,255,255,0.07);border:1px solid rgba(255,255,255,0.1);
                                 color:#a0a09a;font-size:0.75rem;font-weight:400;
                                 padding:2px 10px;border-radius:100px;margin-left:8px;">
                        {{ $federaciones->total() }} registros
                    </span>
                </div>
            </div>
            <button type="button" class="btn-nuevo" data-bs-toggle="modal" data-bs-target="#modalCreateFederacion">
                <i class="bi bi-plus-lg"></i> Nueva Federación
            </button>
        </div>

        {{-- TABLA --}}
        <div class="tabla-card">
            <table class="tabla-moderna">
                <thead>
                    <tr>
                        <th>Logo</th>
                        <th>Nombre</th>
                        <th>País</th>
                        <th>Sigla</th>
                        <th>Confederación</th>
                        <th style="text-align:center;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($federaciones as $f)
                        <tr>
                            {{-- LOGO --}}
                            <td style="text-align:center;">
                                <div class="avatar-logo">
                                    @if($f->logo)
                                        <img src="{{ asset('storage/' . $f->logo) }}" alt="Logo">
                                    @else
                                        <i class="bi bi-flag"></i>
                                    @endif
                                </div>
                            </td>
                            <td><span style="font-weight:500;color:#f0f0eb;">{{ $f->nombre }}</span></td>
                            <td style="color:#a0a09a;">{{ $f->pais ?? '—' }}</td>
                            <td style="color:#a0a09a;">{{ $f->sigla ?? '—' }}</td>
                            <td style="color:#a0a09a;">
                                {{ $f->confederacion->codigo ?? $f->confederacion->nombre ?? '—' }}
                            </td>
                            <td style="text-align:center;">
                                <div style="display:flex;align-items:center;justify-content:center;gap:6px;">
                                    <button class="accion-btn info" title="Ver detalles"
                                            data-bs-toggle="modal" data-bs-target="#modalShow{{ $f->id }}">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <button class="accion-btn warning" title="Editar"
                                            data-bs-toggle="modal" data-bs-target="#modalEdit{{ $f->id }}">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="{{ route('federaciones.destroy', $f->id) }}"
                                          method="POST" class="d-inline delete-form">
                                        @csrf @method('DELETE')
                                        <button type="button" class="accion-btn danger delete-btn" title="Eliminar">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        {{-- ══════════════════════════════════════════
                             MODAL SHOW FEDERACIÓN
                        ══════════════════════════════════════════ --}}
                        <div class="modal fade" id="modalShow{{ $f->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content modal-dark">
                                    <div class="modal-header-custom">
                                        <div style="display:flex;align-items:center;gap:12px;">
                                            <div class="avatar-logo lg">
                                                @if($f->logo)
                                                    <img src="{{ asset('storage/' . $f->logo) }}" alt="Logo">
                                                @else
                                                    <i class="bi bi-flag"></i>
                                                @endif
                                            </div>
                                            <div>
                                                <div style="font-weight:600;font-size:1rem;color:#f0f0eb;">{{ $f->nombre }}</div>
                                                <div style="font-size:0.78rem;color:#606060;">
                                                    {{ $f->sigla ?? 'Sin sigla' }}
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
                                            <span class="info-val">{{ $f->nombre }}</span>
                                        </div>
                                        <div class="info-row">
                                            <span class="info-lbl"><i class="bi bi-map"></i> País</span>
                                            <span class="info-val">{{ $f->pais ?? '—' }}</span>
                                        </div>
                                        <div class="info-row">
                                            <span class="info-lbl"><i class="bi bi-code-square"></i> Sigla</span>
                                            <span class="info-val">{{ $f->sigla ?? '—' }}</span>
                                        </div>
                                        <div class="info-row">
                                            <span class="info-lbl"><i class="bi bi-globe2"></i> Confederación</span>
                                            <span class="info-val">{{ $f->confederacion->nombre ?? '—' }} {{ $f->confederacion ? '('.$f->confederacion->codigo.')' : '' }}</span>
                                        </div>
                                        <div class="info-row">
                                            <span class="info-lbl"><i class="bi bi-calendar"></i> Creada</span>
                                            <span class="info-val">{{ $f->created_at->format('d/m/Y H:i') }}</span>
                                        </div>
                                        @if($f->updated_at)
                                        <div class="info-row" style="border:none;">
                                            <span class="info-lbl"><i class="bi bi-clock-history"></i> Actualizada</span>
                                            <span class="info-val">{{ $f->updated_at->format('d/m/Y H:i') }}</span>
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
                             MODAL EDIT FEDERACIÓN
                        ══════════════════════════════════════════ --}}
                        <div class="modal fade" id="modalEdit{{ $f->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content modal-dark">
                                    <div class="modal-header-custom" style="background:rgba(234,179,8,0.08);border-bottom-color:rgba(234,179,8,0.15);">
                                        <div style="display:flex;align-items:center;gap:10px;">
                                            <i class="bi bi-pencil-square" style="color:#fde047;"></i>
                                            <span style="font-weight:600;color:#f0f0eb;">Editar Federación</span>
                                        </div>
                                        <button type="button" class="modal-close-btn" data-bs-dismiss="modal">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </div>
                                    <form action="{{ route('federaciones.update', $f->id) }}"
                                          method="POST" enctype="multipart/form-data">
                                        @csrf @method('PUT')
                                        <div class="modal-body-custom">
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label class="form-label-custom">Nombre</label>
                                                    <input type="text" name="nombre" class="form-input-custom"
                                                           value="{{ $f->nombre }}" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label-custom">País</label>
                                                    <input type="text" name="pais" class="form-input-custom"
                                                           value="{{ $f->pais }}">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label-custom">Sigla</label>
                                                    <input type="text" name="sigla" class="form-input-custom"
                                                           value="{{ $f->sigla }}" placeholder="Ej: FBF, AFA">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label-custom">Confederación</label>
                                                    <select name="confederacion_id" class="form-input-custom">
                                                        <option value="">— Sin confederación —</option>
                                                        @foreach($confederaciones as $c)
                                                            <option value="{{ $c->id }}"
                                                                {{ old('confederacion_id', $f->confederacion_id) == $c->id ? 'selected' : '' }}>
                                                                {{ $c->nombre }} ({{ $c->codigo }})
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-12">
                                                    <label class="form-label-custom">Logo actual</label>
                                                    <div class="mb-2">
                                                        @if($f->logo)
                                                            <div class="avatar-logo" style="width:60px;height:60px;">
                                                                <img src="{{ asset('storage/' . $f->logo) }}" alt="Logo">
                                                            </div>
                                                        @else
                                                            <div class="avatar-logo" style="width:60px;height:60px;">
                                                                <i class="bi bi-flag"></i>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <label class="form-label-custom">Subir nuevo logo</label>
                                                    <input type="file" name="logo" class="form-input-custom" accept="image/*">
                                                    <div style="font-size:0.72rem;color:#606060;margin-top:5px;">
                                                        Deja vacío si no deseas cambiar el logo.
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer-custom">
                                            <button type="button" class="btn-modal-sec" data-bs-dismiss="modal">Cancelar</button>
                                            <button type="submit" class="btn-modal-pri">
                                                <i class="bi bi-save"></i> Guardar cambios
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                    @empty
                        <tr>
                            <td colspan="6" style="padding:2rem; text-align:center; color:#606060;">
                                <i class="bi bi-inbox" style="font-size:2rem; display:block; margin-bottom:0.5rem;"></i>
                                No hay federaciones registradas
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINACIÓN --}}
        <div class="mt-4">
            {{ $federaciones->links() }}
        </div>

    </div>

    {{-- ══════════════════════════════════════════
         MODAL CREATE FEDERACIÓN
    ══════════════════════════════════════════ --}}
    <div class="modal fade" id="modalCreateFederacion" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-dark">
                <div class="modal-header-custom" style="background:rgba(26,122,60,0.08);border-bottom-color:rgba(26,122,60,0.2);">
                    <div style="display:flex;align-items:center;gap:10px;">
                        <i class="bi bi-flag-fill" style="color:#23a352;"></i>
                        <span style="font-weight:600;color:#f0f0eb;">Registrar Nueva Federación</span>
                    </div>
                    <button type="button" class="modal-close-btn" data-bs-dismiss="modal">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
                <form action="{{ route('federaciones.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body-custom">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label-custom">Nombre</label>
                                <input type="text" name="nombre" class="form-input-custom" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">País</label>
                                <input type="text" name="pais" class="form-input-custom" placeholder="Ej: Bolivia">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Sigla</label>
                                <input type="text" name="sigla" class="form-input-custom" placeholder="Ej: FBF, AFA">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Confederación</label>
                                <select name="confederacion_id" class="form-input-custom">
                                    <option value="">— Sin confederación —</option>
                                    @foreach($confederaciones as $c)
                                        <option value="{{ $c->id }}">{{ $c->nombre }} ({{ $c->codigo }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label-custom">Logo de la Federación</label>
                                <input type="file" name="logo" class="form-input-custom" accept="image/*">
                                <div style="font-size:0.72rem;color:#606060;margin-top:5px;">
                                    Formatos permitidos: JPG, PNG, GIF, WEBP.
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer-custom">
                        <button type="button" class="btn-modal-sec" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn-modal-pri">
                            <i class="bi bi-save"></i> Guardar
                        </button>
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

        /* ── Avatar para logo (cuadrado redondeado) ──────────────── */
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
            -webkit-appearance: none;
        }
        .form-input-custom:focus {
            outline: none;
            border-color: #1a7a3c;
            box-shadow: 0 0 0 3px rgba(26,122,60,0.2);
        }
        .form-input-custom::placeholder { color: #3a3a3a; }
        .form-input-custom[type="file"] {
            padding: 0.4rem 0.85rem;
            background: #1e1e1e;
            color: #a0a09a;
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

        /* Botones de modales */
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

        /* Paginación personalizada (opcional) */
        .pagination {
            justify-content: center;
        }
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
        // Confirmación de eliminación con SweetAlert oscuro
        document.querySelectorAll('.delete-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const form = this.closest('form');
                const row = this.closest('tr');
                const nombre = row.querySelector('td:nth-child(2) span')?.innerText || 'esta federación';
                Swal.fire({
                    title: '¿Eliminar federación?',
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
                            text: 'Eliminando federación',
                            allowOutsideClick: false,
                            background: '#161616',
                            didOpen: () => Swal.showLoading()
                        });
                        form.submit();
                    }
                });
            });
        });

        // Limpiar formulario del modal crear al cerrarse
        document.addEventListener('DOMContentLoaded', function() {
            const createModal = document.getElementById('modalCreateFederacion');
            if (createModal) {
                createModal.addEventListener('hidden.bs.modal', function () {
                    this.querySelector('form').reset();
                });
            }
        });

        // Si hay errores de validación, mostrar el modal correspondiente
        @if($errors->any())
            @php
                $hasFederacionErrors = $errors->has('nombre') || $errors->has('sigla') || $errors->has('logo');
            @endphp
            @if($hasFederacionErrors)
                document.addEventListener('DOMContentLoaded', function() {
                    @if(isset($f) && $f->id)
                        const editModalEl = document.getElementById('modalEdit{{ $f->id }}');
                        if (editModalEl) new bootstrap.Modal(editModalEl).show();
                    @else
                        const createModalEl = document.getElementById('modalCreateFederacion');
                        if (createModalEl) new bootstrap.Modal(createModalEl).show();
                    @endif
                });
            @endif
        @endif
    </script>
    @endpush
</x-app-layout>