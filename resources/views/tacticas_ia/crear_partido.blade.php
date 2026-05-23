<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h2 class="fw-bold text-white mb-0">
                <i class="bi bi-plus-circle me-2"></i> Ingresar Partido
            </h2>
            <a href="{{ route('tacticas.index') }}" class="btn-cancelar-header">
                <i class="bi bi-arrow-left me-1"></i> Volver
            </a>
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

        <div class="form-section">
            <div class="form-section-title">
                <i class="bi bi-calendar-event"></i> Datos del partido
            </div>
            <div class="form-section-body">
                <form action="{{ route('tacticas.guardar_partido') }}" method="POST">
                    @csrf

                    {{-- DATOS BÁSICOS --}}
                    <div class="row g-3 mb-4">
                        <div class="col-md-3">
                            <label class="form-label-custom">Equipo Local</label>
                            <select name="equipo_local_id" class="form-input-custom" required>
                                <option value="">Selecciona</option>
                                @foreach($equipos as $equipo)
                                    <option value="{{ $equipo->id }}">{{ $equipo->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label-custom">Equipo Visitante</label>
                            <select name="equipo_visitante_id" class="form-input-custom" required>
                                <option value="">Selecciona</option>
                                @foreach($equipos as $equipo)
                                    <option value="{{ $equipo->id }}">{{ $equipo->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label-custom">Goles Local</label>
                            <input type="number" name="goles_local" class="form-input-custom" min="0" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label-custom">Goles Visitante</label>
                            <input type="number" name="goles_visitante" class="form-input-custom" min="0" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label-custom">Fecha</label>
                            <input type="date" name="fecha" class="form-input-custom" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label-custom">Temporada</label>
                            <input type="number" name="temporada" class="form-input-custom" value="{{ date('Y') }}" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label-custom">Jornada</label>
                            <input type="number" name="jornada" class="form-input-custom">
                        </div>
                    </div>

                    <hr class="my-4" style="border-color:rgba(255,255,255,0.06);">

                    <div class="row g-4">

                        {{-- STATS LOCAL --}}
                        <div class="col-md-6">
                            <div class="form-section-subtitle">
                                <i class="bi bi-house-fill text-primary me-1"></i> Estadísticas Local
                            </div>
                            <div class="row g-2 mt-2">
                                <div class="col-6">
                                    <label class="form-label-custom small">Formación</label>
                                    <input type="text" name="formacion_local" class="form-input-custom" placeholder="4-3-3">
                                </div>
                                <div class="col-6">
                                    <label class="form-label-custom small">Posesión %</label>
                                    <input type="number" name="posesion_local" class="form-input-custom" min="0" max="100" placeholder="50">
                                </div>
                                <div class="col-6">
                                    <label class="form-label-custom small">Tiros totales</label>
                                    <input type="number" name="tiros_local" class="form-input-custom" min="0">
                                </div>
                                <div class="col-6">
                                    <label class="form-label-custom small">Tiros a puerta</label>
                                    <input type="number" name="tiros_puerta_local" class="form-input-custom" min="0">
                                </div>
                                <div class="col-4">
                                    <label class="form-label-custom small">Corners</label>
                                    <input type="number" name="corners_local" class="form-input-custom" min="0">
                                </div>
                                <div class="col-4">
                                    <label class="form-label-custom small">Faltas</label>
                                    <input type="number" name="faltas_local" class="form-input-custom" min="0">
                                </div>
                                <div class="col-4">
                                    <label class="form-label-custom small">Amarillas</label>
                                    <input type="number" name="amarillas_local" class="form-input-custom" min="0">
                                </div>
                                <div class="col-4">
                                    <label class="form-label-custom small">Rojas</label>
                                    <input type="number" name="rojas_local" class="form-input-custom" min="0">
                                </div>
                                <div class="col-12">
                                    <label class="form-label-custom small">Notas</label>
                                    <input type="text" name="notas_local" class="form-input-custom" placeholder="Ej: Jugó con línea de 5">
                                </div>
                            </div>
                        </div>

                        {{-- STATS VISITANTE --}}
                        <div class="col-md-6">
                            <div class="form-section-subtitle">
                                <i class="bi bi-airplane-fill text-danger me-1"></i> Estadísticas Visitante
                            </div>
                            <div class="row g-2 mt-2">
                                <div class="col-6">
                                    <label class="form-label-custom small">Formación</label>
                                    <input type="text" name="formacion_visitante" class="form-input-custom" placeholder="4-4-2">
                                </div>
                                <div class="col-6">
                                    <label class="form-label-custom small">Posesión %</label>
                                    <input type="number" name="posesion_visitante" class="form-input-custom" min="0" max="100" placeholder="50">
                                </div>
                                <div class="col-6">
                                    <label class="form-label-custom small">Tiros totales</label>
                                    <input type="number" name="tiros_visitante" class="form-input-custom" min="0">
                                </div>
                                <div class="col-6">
                                    <label class="form-label-custom small">Tiros a puerta</label>
                                    <input type="number" name="tiros_puerta_visitante" class="form-input-custom" min="0">
                                </div>
                                <div class="col-4">
                                    <label class="form-label-custom small">Corners</label>
                                    <input type="number" name="corners_visitante" class="form-input-custom" min="0">
                                </div>
                                <div class="col-4">
                                    <label class="form-label-custom small">Faltas</label>
                                    <input type="number" name="faltas_visitante" class="form-input-custom" min="0">
                                </div>
                                <div class="col-4">
                                    <label class="form-label-custom small">Amarillas</label>
                                    <input type="number" name="amarillas_visitante" class="form-input-custom" min="0">
                                </div>
                                <div class="col-4">
                                    <label class="form-label-custom small">Rojas</label>
                                    <input type="number" name="rojas_visitante" class="form-input-custom" min="0">
                                </div>
                                <div class="col-12">
                                    <label class="form-label-custom small">Notas</label>
                                    <input type="text" name="notas_visitante" class="form-input-custom" placeholder="Ej: Jugó replegado">
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn-guardar">
                            <i class="bi bi-save me-1"></i> Guardar Partido
                        </button>
                        <a href="{{ route('tacticas.index') }}" class="btn-cancelar">
                            <i class="bi bi-x-circle me-1"></i> Cancelar
                        </a>
                    </div>

                </form>
            </div>
        </div>

    </div>

    @push('styles')
    <style>
        /* ========== ESTILOS UNIFICADOS (oscuro) ========== */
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
        }
        .form-section-subtitle {
            font-size: 0.8rem;
            font-weight: 600;
            color: #a0a09a;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            margin-bottom: 0.5rem;
        }
        .form-section-body {
            padding: 1.25rem;
        }
        .form-label-custom {
            display: block;
            font-size: 0.72rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #606060;
            margin-bottom: 0.25rem;
        }
        .form-label-custom.small {
            font-size: 0.65rem;
            text-transform: none;
            letter-spacing: normal;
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

        .btn-guardar {
            background: #1a7a3c;
            border: none;
            color: #fff;
            border-radius: 8px;
            padding: 0.5rem 1.25rem;
            font-size: 0.875rem;
            font-weight: 500;
            font-family: 'DM Sans', sans-serif;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: background 0.15s;
        }
        .btn-guardar:hover { background: #23a352; }

        .btn-cancelar {
            background: rgba(220,38,38,0.1);
            border: 1px solid rgba(220,38,38,0.25);
            color: #f87171;
            border-radius: 8px;
            padding: 0.5rem 1.25rem;
            font-size: 0.875rem;
            font-family: 'DM Sans', sans-serif;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: background 0.15s;
        }
        .btn-cancelar:hover { background: rgba(220,38,38,0.2); color: #f87171; }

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
    </style>
    @endpush
</x-app-layout>