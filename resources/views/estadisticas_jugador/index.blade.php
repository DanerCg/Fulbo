<x-app-layout>
    <x-slot name="header">
        <h2 class="fw-bold text-white">
            <i class="bi bi-graph-up me-2"></i> Estadísticas de Jugadores por Partido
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
                    Gestión de Estadísticas
                    <span style="background:rgba(255,255,255,0.07);border:1px solid rgba(255,255,255,0.1);
                                 color:#a0a09a;font-size:0.75rem;font-weight:400;
                                 padding:2px 10px;border-radius:100px;margin-left:8px;">
                        {{ $partidos->count() }} partidos con estadísticas
                    </span>
                </div>
            </div>
            <button type="button" class="btn-nuevo" data-bs-toggle="modal" data-bs-target="#modalCreateEstadistica">
                <i class="bi bi-plus-lg"></i> Nueva Estadística
            </button>
        </div>

        @if($partidos->isEmpty())
            <div class="alert alert-info border-0" style="background:rgba(37,99,235,0.1);border-left:3px solid #2563eb; color:#a0a09a;">
                No hay registros aún.
            </div>
        @else
            {{-- TABLA --}}
            <div class="tabla-card">
                <table class="tabla-moderna">
                    <thead>
                        <tr>
                            <th>Jugador</th>
                            <th>Partido</th>
                            <th>Competición</th>
                            <th>Fecha</th>
                            <th style="text-align:center;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($partidos as $partido)
                            @php $jugador = $partido->estadisticas->first()?->jugador; @endphp
                            @if($jugador)
                                <tr>
                                    <td><span style="font-weight:500;color:#f0f0eb;">{{ $jugador->nombre }} {{ $jugador->apellido }}</span></td>
                                    <td>
                                        <strong style="color:#f0f0eb;">{{ $partido->equipoLocal->nombre }}</strong>
                                        <span class="text-muted">vs</span>
                                        <strong style="color:#f0f0eb;">{{ $partido->equipoVisitante->nombre }}</strong>
                                    </td>
                                    <td style="color:#a0a09a;">{{ $partido->competicion->nombre }}</td>
                                    <td style="color:#a0a09a;">{{ $partido->fecha->format('d/m/Y') }}</td>
                                    <td style="text-align:center;">
                                        <div style="display:flex;align-items:center;justify-content:center;gap:6px;">
                                            <button class="accion-btn info" title="Ver detalles"
                                                    data-bs-toggle="modal" data-bs-target="#modalShow{{ $partido->id }}">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                            <form action="{{ route('estadisticas-jugador.destroy', $partido->id) }}" method="POST" class="d-inline delete-form">
                                                @csrf @method('DELETE')
                                                <button type="button" class="accion-btn danger delete-btn" title="Eliminar">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>

                                {{-- MODAL SHOW (detalles del partido + estadísticas) --}}
                                <div class="modal fade" id="modalShow{{ $partido->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-lg modal-dialog-centered">
                                        <div class="modal-content modal-dark">
                                            <div class="modal-header-custom">
                                                <div style="display:flex;align-items:center;gap:12px;">
                                                    <div class="avatar-stats">
                                                        <i class="bi bi-bar-chart-fill"></i>
                                                    </div>
                                                    <div>
                                                        <div style="font-weight:600;font-size:1rem;color:#f0f0eb;">
                                                            {{ $partido->equipoLocal->nombre }} vs {{ $partido->equipoVisitante->nombre }}
                                                        </div>
                                                        <div style="font-size:0.78rem;color:#606060;">
                                                            {{ $partido->competicion->nombre }} · {{ $partido->fecha->format('d/m/Y') }}
                                                        </div>
                                                    </div>
                                                </div>
                                                <button type="button" class="modal-close-btn" data-bs-dismiss="modal">
                                                    <i class="bi bi-x-lg"></i>
                                                </button>
                                            </div>
                                            <div class="modal-body-custom">
                                                <div class="d-flex justify-content-center align-items-center mb-4">
                                                    <div class="text-center me-4">
                                                        <div class="avatar-team">
                                                            @if($partido->equipoLocal->logo)
                                                                <img src="{{ asset('storage/' . $partido->equipoLocal->logo) }}" alt="Logo">
                                                            @else
                                                                <i class="bi bi-shield"></i>
                                                            @endif
                                                        </div>
                                                        <div class="fw-semibold mt-1" style="color:#f0f0eb;">{{ $partido->equipoLocal->nombre }}</div>
                                                    </div>
                                                    <div class="fs-2 mx-3 fw-bold" style="color:#fde047;">
                                                        {{ $partido->marcador_local }} - {{ $partido->marcador_visitante }}
                                                    </div>
                                                    <div class="text-center ms-4">
                                                        <div class="avatar-team">
                                                            @if($partido->equipoVisitante->logo)
                                                                <img src="{{ asset('storage/' . $partido->equipoVisitante->logo) }}" alt="Logo">
                                                            @else
                                                                <i class="bi bi-shield"></i>
                                                            @endif
                                                        </div>
                                                        <div class="fw-semibold mt-1" style="color:#f0f0eb;">{{ $partido->equipoVisitante->nombre }}</div>
                                                    </div>
                                                </div>

                                                <hr style="border-color:rgba(255,255,255,0.06);">

                                                <h6 class="fw-bold mb-3" style="color:#a0a09a;"><i class="bi bi-clipboard-data me-2"></i>Estadísticas del partido</h6>

                                                @if($partido->estadisticas->isEmpty())
                                                    <p class="text-muted">Sin estadísticas registradas.</p>
                                                @else
                                                    @foreach($partido->estadisticas as $est)
                                                        <div class="info-row">
                                                            <span class="info-lbl">{{ $est->tipoEstadistica->nombre }}</span>
                                                            <span class="info-val">
                                                                <span class="badge" style="background:#2e7d32; color:#fff;">{{ $est->valor }}</span>
                                                                <a href="{{ route('estadisticas-jugador.edit', $est->id) }}" class="accion-btn warning ms-2" style="width:28px;height:28px;font-size:0.7rem;display:inline-flex;" title="Editar estadística">
                                                                    <i class="bi bi-pencil"></i>
                                                                </a>
                                                            </span>
                                                        </div>
                                                    @endforeach
                                                @endif
                                            </div>
                                            <div class="modal-footer-custom">
                                                <button class="btn-modal-sec" data-bs-dismiss="modal">Cerrar</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- ═══════════════════════════════════════════════════════════
         MODAL CREAR ESTADÍSTICA (con formulario dinámico)
    ═══════════════════════════════════════════════════════════ --}}
    <div class="modal fade" id="modalCreateEstadistica" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content modal-dark">
                <div class="modal-header-custom" style="background:rgba(26,122,60,0.08);border-bottom-color:rgba(26,122,60,0.2);">
                    <div style="display:flex;align-items:center;gap:10px;">
                        <i class="bi bi-plus-circle" style="color:#23a352;"></i>
                        <span style="font-weight:600;color:#f0f0eb;">Nueva Estadística</span>
                    </div>
                    <button type="button" class="modal-close-btn" data-bs-dismiss="modal">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
                <div class="modal-body-custom">
                    <form action="{{ route('estadisticas-jugador.store') }}" method="POST">
                        @csrf

                        {{-- COMPETICIÓN --}}
                        <div class="mb-3">
                            <label class="form-label-custom">Competición</label>
                            <select id="select-competicion" name="competicion_id" class="form-input-custom" required>
                                <option value="">-- Selecciona una competición --</option>
                                @foreach($competiciones as $c)
                                    <option value="{{ $c->id }}">{{ $c->nombre }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- PARTIDO (se llena vía AJAX) --}}
                        <div class="mb-3">
                            <label class="form-label-custom">Partido</label>
                            <select id="select-partido" name="partido_id" class="form-input-custom" required>
                                <option value="">-- Selecciona un partido --</option>
                            </select>
                        </div>

                        {{-- JUGADOR --}}
                        <div class="mb-3">
                            <label class="form-label-custom">Jugador</label>
                            <select name="jugador_id" class="form-input-custom" required>
                                <option value="">-- Selecciona un jugador --</option>
                                @foreach($jugadores as $jug)
                                    <option value="{{ $jug->id }}">{{ $jug->nombre }} {{ $jug->apellido }}</option>
                                @endforeach
                            </select>
                        </div>

                        <hr style="border-color:rgba(255,255,255,0.06);">

                        <h5 class="fw-bold mb-3" style="color:#a0a09a;"><i class="bi bi-graph-up me-2"></i>Estadísticas</h5>

                        <div id="estadisticas-container">
                            <div class="row g-2 mb-3 estadistica-row align-items-end">
                                <div class="col-md-5">
                                    <label class="form-label-custom">Tipo de estadística</label>
                                    <select class="form-input-custom" name="estadisticas[0][tipo_estadistica_id]" required>
                                        <option value="">-- Selecciona un tipo --</option>
                                        @foreach($tiposEstadisticas as $tipo)
                                            <option value="{{ $tipo->id }}">{{ $tipo->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label-custom">Valor</label>
                                    <input class="form-input-custom" name="estadisticas[0][valor]" required>
                                </div>
                                <div class="col-md-2">
                                    <button type="button" class="btn-modal-pri w-100 add-estadistica" style="background:#2e7d32;">+</button>
                                </div>
                            </div>
                        </div>

                        <div class="text-end mt-4">
                            <button type="submit" class="btn-modal-pri">Guardar Estadísticas</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('styles')
    <style>
        /* ── Botón nuevo (idéntico a otros módulos) ────────────── */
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

        /* ── Tabla oscura ──────────────────────────────────────── */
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

        /* ── Avatar para estadísticas ──────────────────────────── */
        .avatar-stats {
            width: 48px; height: 48px;
            border-radius: 50%;
            background: linear-gradient(135deg, #1a7a3c, #23a352);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            color: #fff;
            border: 1px solid rgba(255,255,255,0.1);
        }
        .avatar-team {
            width: 64px; height: 64px;
            background: #1e1e1e;
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            margin: 0 auto;
        }
        .avatar-team img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        .avatar-team i {
            font-size: 1.8rem;
            color: #a0a09a;
        }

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
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Formularios oscuros */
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
        // Eliminar partido con todas sus estadísticas (confirmación oscura)
        document.querySelectorAll('.delete-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const form = this.closest('form');
                const row = this.closest('tr');
                const partidoText = row.querySelector('td:nth-child(2)')?.innerText || 'este partido';
                Swal.fire({
                    title: '¿Eliminar este partido?',
                    html: `Se eliminarán todas las estadísticas asociadas a <strong>${partidoText}</strong>.`,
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
                            text: 'Eliminando registro',
                            allowOutsideClick: false,
                            background: '#161616',
                            didOpen: () => Swal.showLoading()
                        });
                        form.submit();
                    }
                });
            });
        });

        // Filtrar partidos por competición (AJAX)
        document.getElementById("select-competicion").addEventListener("change", async function () {
            const compId = this.value;
            const selectPartido = document.getElementById("select-partido");
            selectPartido.innerHTML = `<option value="">-- Selecciona un partido --</option>`;
            if (!compId) return;
            try {
                const response = await fetch(`/ajax/partidos-por-competicion/${compId}`);
                const partidos = await response.json();
                partidos.forEach(p => {
                    selectPartido.innerHTML += `
                        <option value="${p.id}">
                            ${p.equipo_local.nombre} vs ${p.equipo_visitante.nombre}
                            — ${p.fecha_formateada}
                        </option>
                    `;
                });
            } catch (error) {
                console.error("Error al cargar partidos:", error);
            }
        });

        // Estadísticas dinámicas (añadir/eliminar filas)
        let contador = 1;
        document.addEventListener("click", function (e) {
            if (e.target.classList.contains("add-estadistica")) {
                let row = e.target.closest(".estadistica-row");
                let clone = row.cloneNode(true);
                clone.querySelectorAll("input, select").forEach(el => el.value = "");
                clone.querySelector("select").name = `estadisticas[${contador}][tipo_estadistica_id]`;
                clone.querySelector("input").name = `estadisticas[${contador}][valor]`;
                let btn = clone.querySelector("button");
                btn.classList.remove("add-estadistica", "btn-modal-pri");
                btn.classList.add("remove-estadistica", "btn-modal-sec");
                btn.textContent = "❌";
                document.getElementById("estadisticas-container").appendChild(clone);
                contador++;
            }
            if (e.target.classList.contains("remove-estadistica")) {
                e.target.closest(".estadistica-row").remove();
            }
        });
    </script>
    @endpush
</x-app-layout>