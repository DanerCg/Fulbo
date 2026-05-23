<x-app-layout>
    <x-slot name="header">
        <h2 class="fw-bold text-white">
            <i class="bi bi-people-fill me-2"></i> Usuarios
        </h2>
    </x-slot>

    <div class="container-fluid">

        {{-- ALERTA --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 mb-4" role="alert"
                 style="background:rgba(22,163,74,0.15);border-left:3px solid #16a34a !important;color:#86efac;">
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
                    Gestión de Usuarios
                    <span style="background:rgba(255,255,255,0.07);border:1px solid rgba(255,255,255,0.1);
                                 color:#a0a09a;font-size:0.75rem;font-weight:400;
                                 padding:2px 10px;border-radius:100px;margin-left:8px;">
                        {{ $items->count() }} registros
                    </span>
                </div>
            </div>
            <button type="button" class="btn-nuevo" data-bs-toggle="modal" data-bs-target="#modalCreateUser">
                <i class="bi bi-plus-lg"></i> Nuevo Usuario
            </button>
        </div>

        {{-- TABLA --}}
        <div class="tabla-card">
            <table class="tabla-moderna">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Usuario</th>
                        <th>Email</th>
                        <th>Rol</th>
                        <th style="text-align:center;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $user)
                    <tr>
                        <td style="color:#606060;font-size:0.8rem;">{{ $user->id }}</td>

                        {{-- Avatar + nombre --}}
                        <td>
                            <div style="display:flex;align-items:center;gap:10px;">
                                <div class="avatar-user">
                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                </div>
                                <span style="font-weight:500;color:#f0f0eb;">{{ $user->name }}</span>
                            </div>
                        </td>

                        <td style="color:#a0a09a;font-size:0.875rem;">{{ $user->email }}</td>

                        {{-- Rol badge --}}
                        <td>
                            @if($user->role)
                                <span class="rol-badge">{{ $user->role->nombre }}</span>
                            @else
                                <span style="color:#606060;font-size:0.8rem;">Sin rol</span>
                            @endif
                        </td>

                        {{-- Acciones --}}
                        <td style="text-align:center;">
                            <div style="display:flex;align-items:center;justify-content:center;gap:6px;">
                                <button class="accion-btn info" title="Ver detalles"
                                        data-bs-toggle="modal" data-bs-target="#modalShow{{ $user->id }}">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <button class="accion-btn warning" title="Editar"
                                        data-bs-toggle="modal" data-bs-target="#modalEdit{{ $user->id }}">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form action="{{ route('user.destroy', $user->id) }}" method="POST" class="d-inline delete-form">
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
                    <div class="modal fade" id="modalShow{{ $user->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content modal-dark">
                                <div class="modal-header-custom">
                                    <div style="display:flex;align-items:center;gap:12px;">
                                        <div class="avatar-user lg">{{ strtoupper(substr($user->name, 0, 2)) }}</div>
                                        <div>
                                            <div style="font-weight:600;font-size:1rem;color:#f0f0eb;">{{ $user->name }}</div>
                                            <div style="font-size:0.78rem;color:#606060;">
                                                @if($user->role)
                                                    <span class="rol-badge sm">{{ $user->role->nombre }}</span>
                                                @else
                                                    Sin rol asignado
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <button type="button" class="modal-close-btn" data-bs-dismiss="modal">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </div>
                                <div class="modal-body-custom">
                                    <div class="info-row">
                                        <span class="info-lbl"><i class="bi bi-envelope"></i> Email</span>
                                        <span class="info-val">{{ $user->email }}</span>
                                    </div>
                                    <div class="info-row">
                                        <span class="info-lbl"><i class="bi bi-shield-lock"></i> Rol</span>
                                        <span class="info-val">{{ $user->role ? $user->role->nombre : '—' }}</span>
                                    </div>
                                    @if($user->equipo)
                                    <div class="info-row">
                                        <span class="info-lbl"><i class="bi bi-shield"></i> Equipo</span>
                                        <span class="info-val">{{ $user->equipo->nombre }}</span>
                                    </div>
                                    @endif
                                    <div class="info-row">
                                        <span class="info-lbl"><i class="bi bi-calendar"></i> Creado</span>
                                        <span class="info-val">{{ $user->created_at->format('d/m/Y H:i') }}</span>
                                    </div>
                                    @if($user->updated_at)
                                    <div class="info-row" style="border:none;">
                                        <span class="info-lbl"><i class="bi bi-clock-history"></i> Actualizado</span>
                                        <span class="info-val">{{ $user->updated_at->format('d/m/Y H:i') }}</span>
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
                    <div class="modal fade" id="modalEdit{{ $user->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content modal-dark">
                                <div class="modal-header-custom" style="background:rgba(234,179,8,0.08);border-bottom-color:rgba(234,179,8,0.15);">
                                    <div style="display:flex;align-items:center;gap:10px;">
                                        <i class="bi bi-pencil-square" style="color:#fde047;"></i>
                                        <span style="font-weight:600;color:#f0f0eb;">Editar Usuario</span>
                                    </div>
                                    <button type="button" class="modal-close-btn" data-bs-dismiss="modal">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </div>
                                <form action="{{ route('user.update', $user->id) }}" method="POST">
                                    @csrf @method('PUT')
                                    <div class="modal-body-custom">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label-custom">Nombre</label>
                                                <input type="text" name="name" class="form-input-custom"
                                                       value="{{ $user->name }}" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label-custom">Email</label>
                                                <input type="email" name="email" class="form-input-custom"
                                                       value="{{ $user->email }}" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label-custom">Nueva contraseña</label>
                                                <input type="password" name="password" class="form-input-custom"
                                                       placeholder="Dejar vacío para no cambiar">
                                                <div style="font-size:0.72rem;color:#606060;margin-top:4px;">
                                                    Deja vacío si no deseas cambiarla
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label-custom">Rol</label>
                                                <select class="form-input-custom" name="role_id" required>
                                                    <option value="">Selecciona un rol</option>
                                                    @foreach($roles as $role)
                                                        <option value="{{ $role->id }}"
                                                            {{ $user->role_id == $role->id ? 'selected' : '' }}>
                                                            {{ $role->nombre }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-12" id="equipo-container-edit{{ $user->id }}"
                                                 style="{{ $user->role_id == 2 ? '' : 'display:none;' }}">
                                                <label class="form-label-custom">Asignar Equipo</label>
                                                <select class="form-input-custom" name="equipo_id">
                                                    <option value="">Selecciona un equipo</option>
                                                    @foreach($equipos as $equipo)
                                                        <option value="{{ $equipo->id }}"
                                                            {{ $user->equipo_id == $equipo->id ? 'selected' : '' }}>
                                                            {{ $equipo->nombre }}
                                                            @if($equipo->user_id && $equipo->user_id != $user->id)
                                                                (Ya tiene entrenador)
                                                            @endif
                                                        </option>
                                                    @endforeach
                                                </select>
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

                    @endforeach
                </tbody>
            </table>
        </div>

    </div>

    {{-- ══════════════════════════════════════════
         MODAL CREATE
    ══════════════════════════════════════════ --}}
    <div class="modal fade" id="modalCreateUser" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content modal-dark">
                <div class="modal-header-custom" style="background:rgba(26,122,60,0.08);border-bottom-color:rgba(26,122,60,0.2);">
                    <div style="display:flex;align-items:center;gap:10px;">
                        <i class="bi bi-person-plus-fill" style="color:#23a352;"></i>
                        <span style="font-weight:600;color:#f0f0eb;">Registrar Nuevo Usuario</span>
                    </div>
                    <button type="button" class="modal-close-btn" data-bs-dismiss="modal">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
                <form action="{{ route('user.store') }}" method="POST">
                    @csrf
                    <div class="modal-body-custom">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label-custom">Nombre</label>
                                <input type="text" name="name" class="form-input-custom" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Email</label>
                                <input type="email" name="email" class="form-input-custom" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Contraseña</label>
                                <input type="password" name="password" class="form-input-custom" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Rol</label>
                                <select class="form-input-custom" id="role_id_create" name="role_id" required>
                                    <option value="">Selecciona un rol</option>
                                    @foreach($roles as $role)
                                        <option value="{{ $role->id }}">{{ $role->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12" id="equipo-container-create" style="display:none;">
                                <label class="form-label-custom">Asignar Equipo</label>
                                <select class="form-input-custom" name="equipo_id">
                                    <option value="">Selecciona un equipo</option>
                                    @foreach($equipos as $equipo)
                                        <option value="{{ $equipo->id }}">
                                            {{ $equipo->nombre }}
                                            @if($equipo->user_id) (Ya tiene entrenador) @endif
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer-custom">
                        <button type="button" class="btn-modal-sec" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn-modal-pri">
                            <i class="bi bi-person-plus"></i> Registrar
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

        /* ── Avatar ────────────────────────────────────────────── */
        .avatar-user {
            width: 34px; height: 34px;
            border-radius: 50%;
            background: linear-gradient(135deg, #1a7a3c, #23a352);
            color: #fff;
            font-size: 0.7rem;
            font-weight: 700;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            border: 1.5px solid rgba(255,255,255,0.1);
        }
        .avatar-user.lg {
            width: 44px; height: 44px;
            font-size: 0.85rem;
        }

        /* ── Rol badge ─────────────────────────────────────────── */
        .rol-badge {
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.1);
            color: #a0a09a;
            font-size: 0.72rem;
            font-weight: 500;
            padding: 3px 10px;
            border-radius: 100px;
        }
        .rol-badge.sm { font-size: 0.65rem; padding: 2px 8px; }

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

        /* ── Modales ───────────────────────────────────────────── */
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

        /* Form inputs en modales */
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
        .form-input-custom option { background: #1e1e1e; color: #f0f0eb; }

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
        // Eliminar con confirmación
        document.querySelectorAll('.delete-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const form = this.closest('form');
                Swal.fire({
                    title: '¿Eliminar usuario?',
                    text: 'Esta acción no se puede deshacer.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar',
                    background: '#161616',
                    color: '#f0f0eb',
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#2e2e2e',
                }).then(r => { if (r.isConfirmed) form.submit(); });
            });
        });

        // Toggle equipo en CREATE
        document.addEventListener('DOMContentLoaded', function() {
            const sel = document.getElementById('role_id_create');
            const box = document.getElementById('equipo-container-create');
            function toggle() {
                box.style.display = sel.value === '2' ? 'block' : 'none';
                if (sel.value !== '2') box.querySelector('select').value = '';
            }
            toggle();
            sel.addEventListener('change', toggle);
        });

        // Toggle equipo en EDIT
        @foreach($items as $user)
        document.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('modalEdit{{ $user->id }}');
            if (!modal) return;
            modal.addEventListener('show.bs.modal', function() {
                const sel = modal.querySelector('select[name="role_id"]');
                const box = modal.querySelector('#equipo-container-edit{{ $user->id }}');
                function toggle() {
                    box.style.display = sel.value === '2' ? 'block' : 'none';
                    if (sel.value !== '2') box.querySelector('select').value = '';
                }
                toggle();
                sel.addEventListener('change', toggle);
            });
        });
        @endforeach
    </script>
    @endpush

</x-app-layout>