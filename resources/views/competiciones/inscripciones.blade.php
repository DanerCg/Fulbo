<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h2 class="fw-bold text-white mb-0">
                    <i class="bi bi-people-fill me-2"></i>
                    Inscribir Equipos - {{ $competicion->nombre }}
                </h2>
                <div class="text-muted small mt-1">{{ $competicion->temporada }}</div>
            </div>
            <a href="{{ route('competiciones.index') }}" class="btn-cancelar-header">
                <i class="bi bi-arrow-left me-1"></i> Volver
            </a>
        </div>
    </x-slot>

    <div class="container-fluid py-4">

        {{-- ALERTAS --}}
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

        {{-- Tarjeta de información de la competición --}}
        <div class="info-card mb-4">
            <div class="info-card-header">
                <i class="bi bi-info-circle-fill me-1"></i> Detalles de la competición
            </div>
            <div class="info-card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <div class="info-label">Formato</div>
                        <div class="info-value">{{ ucfirst($competicion->formato) }}</div>
                    </div>
                    <div class="col-md-3">
                        <div class="info-label">Ámbito</div>
                        <div class="info-value">{{ $competicion->es_internacional ? 'Internacional' : 'Nacional / Local' }}</div>
                    </div>
                    <div class="col-md-3">
                        <div class="info-label">Federación base</div>
                        <div class="info-value">{{ $competicion->federacion->nombre ?? '—' }}</div>
                    </div>
                    <div class="col-md-3">
                        <div class="info-label">Confederación</div>
                        <div class="info-value">{{ $competicion->confederacion->codigo ?? $competicion->confederacion->nombre ?? '—' }}</div>
                    </div>
                    <div class="col-md-12">
                        <div class="info-label">Nivel permitido</div>
                        <div class="info-value">
                            @if($competicion->nivel_minimo || $competicion->nivel_maximo)
                                {{ $competicion->nivel_minimo ?? 1 }} - {{ $competicion->nivel_maximo ?? '∞' }}
                            @else
                                Sin restricción por nivel
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Formulario para inscribir nuevo equipo --}}
        <div class="form-section mb-4">
            <div class="form-section-title">
                <i class="bi bi-plus-circle"></i> Inscribir nuevo equipo
            </div>
            <div class="form-section-body">
                <form action="{{ route('competiciones.inscripciones.store', $competicion->id) }}" method="POST" class="row g-3">
                    @csrf

                    <div class="col-md-9">
                        <label class="form-label-custom">Equipo a inscribir</label>
                        <select name="equipo_id" class="form-input-custom" required>
                            <option value="">— Seleccionar equipo —</option>
                            @foreach($equiposDisponibles as $e)
                                <option value="{{ $e->id }}">
                                    {{ $e->nombre }}
                                    @if($e->federacion) — {{ $e->federacion->nombre }} @endif
                                    @if($e->division) ({{ $e->division->nombre }}) @endif
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn-guardar w-100">
                            <i class="bi bi-plus-lg me-1"></i> Inscribir Equipo
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Tabla de equipos inscritos --}}
        <div class="form-section">
            <div class="form-section-title">
                <i class="bi bi-list-ul"></i> Equipos inscritos
                <span class="ms-auto" style="font-size:0.7rem; color:#606060;">Total: {{ $inscripciones->count() }}</span>
            </div>
            <div class="form-section-body">
                <div class="tabla-card">
                    <table class="tabla-moderna">
                        <thead>
                            <tr>
                                <th>Equipo</th>
                                <th>Federación</th>
                                <th>División</th>
                                <th>Nivel</th>
                                <th>Estado</th>
                                <th style="text-align:center;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($inscripciones as $ins)
                                <tr>
                                    <td><span style="font-weight:500;color:#f0f0eb;">{{ $ins->equipo->nombre }}</span></td>
                                    <td>{{ $ins->equipo->federacion->nombre ?? '—' }}</td>
                                    <td>{{ $ins->equipo->division->nombre ?? '—' }}</td>
                                    <td>{{ $ins->equipo->division->nivel ?? '—' }}</td>
                                    <td>
                                        <span class="badge" style="background:{{ $ins->estado == 'activo' ? '#2e7d32' : '#606060' }}; color:#fff;">
                                            {{ ucfirst($ins->estado) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-center">
                                            <form action="{{ route('competiciones.inscripciones.destroy', [$competicion->id, $ins->id]) }}" method="POST" class="d-inline delete-form">
                                                @csrf @method('DELETE')
                                                <button type="button" class="accion-btn danger delete-btn" title="Desinscribir">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" style="padding:2rem; text-align:center; color:#606060;">
                                        <i class="bi bi-inbox" style="font-size:2rem; display:block; margin-bottom:0.5rem;"></i>
                                        No hay equipos inscritos todavía.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    @push('styles')
    <style>
        /* ========== ESTILOS UNIFICADOS (oscuro) ========== */

        /* Tarjeta de información */
        .info-card {
            background: #1e1e1e;
            border: 1px solid rgba(255,255,255,0.08);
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
        .info-label {
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #606060;
            margin-bottom: 0.25rem;
        }
        .info-value {
            font-size: 0.875rem;
            color: #f0f0eb;
            font-weight: 500;
        }

        /* Secciones de formulario */
        .form-section {
            background: #111;
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 14px;
            overflow: hidden;
        }
        .form-section-title {
            padding: 0.85rem 1.25rem;
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #606060;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            background: rgba(0,0,0,0.2);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .form-section-body {
            padding: 1.25rem;
        }

        /* Etiquetas e inputs */
        .form-label-custom {
            display: block;
            font-size: 0.72rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #606060;
            margin-bottom: 0.5rem;
        }
        .form-input-custom {
            width: 100%;
            background: #1e1e1e;
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 8px;
            color: #f0f0eb;
            font-size: 0.875rem;
            font-family: 'DM Sans', sans-serif;
            padding: 0.5rem 0.75rem;
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        .form-input-custom:focus {
            outline: none;
            border-color: #1a7a3c;
            box-shadow: 0 0 0 3px rgba(26,122,60,0.2);
        }
        .form-input-custom::placeholder {
            color: #3a3a3a;
        }
        select.form-input-custom {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%23606060' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.75rem center;
            background-size: 14px;
        }

        /* Botón guardar */
        .btn-guardar {
            background: #1a7a3c;
            border: none;
            color: #fff;
            border-radius: 8px;
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
            font-weight: 500;
            font-family: 'DM Sans', sans-serif;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: background 0.15s;
        }
        .btn-guardar:hover { background: #23a352; }

        /* Botón volver */
        .btn-cancelar-header {
            background: rgba(220,38,38,0.1);
            border: 1px solid rgba(220,38,38,0.25);
            color: #f87171;
            border-radius: 8px;
            padding: 0.4rem 1rem;
            font-size: 0.875rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: background 0.15s;
        }
        .btn-cancelar-header:hover { background: rgba(220,38,38,0.2); color: #f87171; }

        /* Tabla oscura */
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

        /* Botón de acción (eliminar) */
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
        .accion-btn.danger:hover {
            background: rgba(220,38,38,0.15);
            border-color: rgba(220,38,38,0.3);
            color: #f87171;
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
        document.querySelectorAll('.delete-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const form = this.closest('form');
                const row = this.closest('tr');
                const equipo = row.querySelector('td:first-child span')?.innerText || 'este equipo';
                Swal.fire({
                    title: '¿Quitar equipo de la competición?',
                    html: `Estás a punto de desinscribir a <strong>${equipo}</strong><br><span style="color:#f87171;">Esta acción no se puede deshacer.</span>`,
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
                            text: 'Eliminando inscripción',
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