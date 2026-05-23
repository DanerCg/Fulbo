<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <h2 class="fw-bold text-white mb-0">
                <i class="bi bi-continents me-2"></i> Confederaciones
            </h2>
            <button type="button" class="btn-nuevo" data-bs-toggle="modal" data-bs-target="#modalCreateSeleccion">
                <i class="bi bi-plus-lg me-1"></i> Nueva Selección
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

        @if($confederaciones->isEmpty())
            <div class="text-center py-5">
                <i class="bi bi-emoji-frown fs-1 text-muted mb-3"></i>
                <h4 class="text-muted">No hay confederaciones</h4>
                <p class="text-muted mb-4">No se han registrado confederaciones.</p>
                <button type="button" class="btn-nuevo" data-bs-toggle="modal" data-bs-target="#modalCreateSeleccion">
                    <i class="bi bi-plus-lg me-1"></i> Crear Primera Selección
                </button>
            </div>
        @else
            <div class="row g-4">
                @foreach($confederaciones as $conf)
                    <div class="col-md-6 col-lg-4">
                        <div class="card-confederacion">
                            <div class="card-body">
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <!-- Logo -->
                                    <div class="avatar-logo" style="width: 56px; height: 56px; border-radius: 12px;">
                                        @if($conf->logo)
                                            <img src="{{ asset('storage/' . $conf->logo) }}" alt="{{ $conf->nombre }}">
                                        @else
                                            <i class="bi bi-globe-americas"></i>
                                        @endif
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5 class="card-title fw-bold mb-1" style="color:#f0f0eb;">{{ $conf->nombre }}</h5>
                                        <small class="text-muted d-block">
                                            <i class="bi bi-code me-1"></i>
                                            {{ $conf->codigo ?? 'Sin código' }}
                                        </small>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top" style="border-top-color:rgba(255,255,255,0.06) !important;">
                                    <span class="badge-confederacion">
                                        <i class="bi bi-flag me-1"></i>
                                        {{ $conf->selecciones_count }} selecciones
                                    </span>
                                </div>
                            </div>
                            <div class="card-footer">
                                <a href="{{ route('selecciones.byConfederacion', $conf) }}" class="btn-card-action">
                                    <i class="bi bi-people me-2"></i> Ver Selecciones
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

    </div>

    {{-- ══════════════════════════════════════════
         MODAL CREATE SELECCIÓN
    ══════════════════════════════════════════ --}}
    <div class="modal fade" id="modalCreateSeleccion" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content modal-dark">
                <div class="modal-header-custom" style="background:rgba(26,122,60,0.08);border-bottom-color:rgba(26,122,60,0.2);">
                    <div style="display:flex;align-items:center;gap:10px;">
                        <i class="bi bi-flag-fill" style="color:#23a352;"></i>
                        <span style="font-weight:600;color:#f0f0eb;">Registrar Nueva Selección</span>
                    </div>
                    <button type="button" class="modal-close-btn" data-bs-dismiss="modal">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
                <form action="{{ route('selecciones.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body-custom">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label-custom">Nombre oficial <span class="text-danger">*</span></label>
                                <input type="text" name="nombre" class="form-input-custom" placeholder="Ej: Selección Española de Fútbol" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">País <span class="text-danger">*</span></label>
                                <input type="text" name="pais" class="form-input-custom" placeholder="Ej: España" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label-custom">Código FIFA</label>
                                <input type="text" name="codigo_fifa" class="form-input-custom" maxlength="3" placeholder="Ej: ESP, ARG">
                                <div class="small text-muted mt-1">3 letras (opcional)</div>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label-custom">Seleccionador</label>
                                <input type="text" name="entrenador" class="form-input-custom" placeholder="Ej: Luis de la Fuente">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Confederación <span class="text-danger">*</span></label>
                                <select name="confederacion_id" class="form-input-custom" required>
                                    <option value="">— Seleccione confederación —</option>
                                    @foreach($confederaciones as $conf)
                                        <option value="{{ $conf->id }}">
                                            {{ $conf->nombre }} ({{ $conf->codigo ?? 'Sin código' }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Bandera</label>
                                <input type="file" name="bandera" class="form-input-custom" accept="image/*">
                                <div class="small text-muted mt-1">Formatos: JPG, PNG, SVG (máx. 2MB)</div>
                            </div>
                            <div class="col-12">
                                <div class="form-text text-muted small">
                                    <i class="bi bi-info-circle me-1"></i>
                                    Los campos marcados con <span class="text-danger">*</span> son obligatorios.
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer-custom">
                        <button type="button" class="btn-modal-sec" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn-modal-pri">Guardar Selección</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('styles')
    <style>
        /* ── Botón nuevo (consistente) ─────────────────────────── */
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

        /* ── Tarjeta de confederación (oscura) ──────────────────── */
        .card-confederacion {
            background: #1e1e1e;
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 16px;
            overflow: hidden;
            transition: border-color 0.2s, transform 0.1s;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .card-confederacion:hover {
            border-color: rgba(255,255,255,0.15);
            transform: translateY(-2px);
        }
        .card-confederacion .card-body {
            padding: 1.25rem;
            flex: 1;
        }
        .card-confederacion .card-footer {
            background: rgba(0,0,0,0.2);
            border-top: 1px solid rgba(255,255,255,0.06);
            padding: 0.9rem 1.25rem;
        }
        .badge-confederacion {
            background: rgba(255,255,255,0.06);
            color: #a0a09a;
            padding: 0.3rem 0.8rem;
            border-radius: 30px;
            font-size: 0.75rem;
            font-weight: 500;
        }
        .btn-card-action {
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
        .btn-card-action:hover {
            background: #3a3a3a;
            color: #fff;
        }

        /* ── Avatar logo (ícono o imagen) ───────────────────────── */
        .avatar-logo {
            background: #111;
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

        /* ── Modales oscuros (reutilizados) ─────────────────────── */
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
    </style>
    @endpush

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Actualizar placeholder del nombre según confederación seleccionada
            const confSelect = document.querySelector('select[name="confederacion_id"]');
            const nombreInput = document.querySelector('input[name="nombre"]');
            const paisInput = document.querySelector('input[name="pais"]');
            
            if (confSelect && nombreInput && paisInput) {
                confSelect.addEventListener('change', function() {
                    const selectedOption = this.options[this.selectedIndex];
                    if (selectedOption.value && selectedOption.text) {
                        const confName = selectedOption.text.split(' (')[0];
                        nombreInput.placeholder = `Ej: Selección de ${confName}`;
                        
                        const confCodes = {
                            'UEFA': 'País europeo',
                            'CONMEBOL': 'País sudamericano', 
                            'CONCACAF': 'País norte/centroamericano',
                            'CAF': 'País africano',
                            'AFC': 'País asiático',
                            'OFC': 'País oceánico'
                        };
                        for (const [key, value] of Object.entries(confCodes)) {
                            if (selectedOption.text.includes(key)) {
                                paisInput.placeholder = `Ej: ${value}`;
                                break;
                            }
                        }
                    }
                });
            }
            
            // Validar código FIFA (mayúsculas, solo letras, max 3)
            const codigoInput = document.querySelector('input[name="codigo_fifa"]');
            if (codigoInput) {
                codigoInput.addEventListener('input', function() {
                    this.value = this.value.toUpperCase().replace(/[^A-Z]/g, '').substring(0, 3);
                });
            }
        });
    </script>
    @endpush
</x-app-layout>