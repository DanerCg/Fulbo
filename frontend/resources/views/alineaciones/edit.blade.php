<x-app-layout>
    <x-slot name="header">
        <h2 class="fw-bold text-white">
            <i class="bi bi-pencil-square me-2"></i> Editar Alineación
        </h2>
    </x-slot>

    @php
        $posiciones = $alineacion->posiciones;
        if (is_string($posiciones)) $posiciones = json_decode($posiciones, true);
        $posiciones = collect($posiciones ?? []);
    @endphp

    <div class="container-fluid">
        <form action="{{ route('alineaciones.update', $alineacion->id) }}" method="POST" id="alineacionForm">
            @csrf
            @method('PUT')

            <div class="row g-4">

                {{-- COLUMNA IZQUIERDA --}}
                <div class="col-xl-3 col-lg-4">

                    <div class="form-section mb-3">
                        <div class="form-section-title">
                            <i class="bi bi-pencil-square"></i> Datos básicos
                        </div>
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label-custom">Nombre de la Alineación</label>
                                <input type="text" name="nombre" class="form-input-custom" required
                                       value="{{ $alineacion->nombre }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label-custom">Descripción</label>
                                <textarea name="descripcion" class="form-input-custom" rows="3">{{ $alineacion->descripcion }}</textarea>
                            </div>
                        </div>
                    </div>

                    {{-- Instrucciones --}}
                    <div class="form-section mb-3">
                        <div class="form-section-title">
                            <i class="bi bi-info-circle"></i> Instrucciones
                        </div>
                        <div style="display:flex;flex-direction:column;gap:10px;">
                            <div style="display:flex;align-items:flex-start;gap:10px;">
                                <div style="width:28px;height:28px;border-radius:50%;background:rgba(37,99,235,0.15);
                                            border:1px solid rgba(37,99,235,0.3);display:flex;align-items:center;
                                            justify-content:center;color:#60a5fa;font-size:0.75rem;font-weight:700;flex-shrink:0;">1</div>
                                <span style="font-size:0.8rem;color:#a0a09a;line-height:1.5;">Las fichas ya tienen sus posiciones cargadas</span>
                            </div>
                            <div style="display:flex;align-items:flex-start;gap:10px;">
                                <div style="width:28px;height:28px;border-radius:50%;background:rgba(22,163,74,0.15);
                                            border:1px solid rgba(22,163,74,0.3);display:flex;align-items:center;
                                            justify-content:center;color:#4ade80;font-size:0.75rem;font-weight:700;flex-shrink:0;">2</div>
                                <span style="font-size:0.8rem;color:#a0a09a;line-height:1.5;">Arrastra para reposicionar. Al soltar puedes cambiar el tipo</span>
                            </div>
                            <div style="display:flex;align-items:flex-start;gap:10px;">
                                <div style="width:28px;height:28px;border-radius:50%;background:rgba(212,245,60,0.1);
                                            border:1px solid rgba(212,245,60,0.2);display:flex;align-items:center;
                                            justify-content:center;color:#d4f53c;font-size:0.75rem;font-weight:700;flex-shrink:0;">3</div>
                                <span style="font-size:0.8rem;color:#a0a09a;line-height:1.5;">Las fichas verdes ya tienen tipo asignado</span>
                            </div>
                        </div>
                    </div>

                    {{-- Leyenda --}}
                    <div class="form-section mb-3">
                        <div class="form-section-title">
                            <i class="bi bi-circle-half"></i> Leyenda
                        </div>
                        <div style="display:flex;flex-direction:column;gap:8px;">
                            <div style="display:flex;align-items:center;gap:10px;">
                                <div style="width:24px;height:24px;border-radius:50%;background:radial-gradient(circle at 30% 30%,#38bdf8,#1d4ed8);border:2px solid rgba(255,255,255,0.2);flex-shrink:0;"></div>
                                <span style="font-size:0.8rem;color:#a0a09a;">Sin tipo asignado</span>
                            </div>
                            <div style="display:flex;align-items:center;gap:10px;">
                                <div style="width:24px;height:24px;border-radius:50%;background:#16a34a;border:2px solid rgba(255,255,255,0.2);flex-shrink:0;"></div>
                                <span style="font-size:0.8rem;color:#a0a09a;">Con tipo asignado</span>
                            </div>
                        </div>
                    </div>

                    {{-- Botones --}}
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn-guardar flex-fill">
                            <i class="bi bi-save-fill"></i> Actualizar
                        </button>
                        <button type="button" id="limpiarBtn" class="btn-limpiar">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </button>
                        <a href="{{ route('alineaciones.index') }}" class="btn-cancelar">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    </div>

                </div>

                {{-- COLUMNA DERECHA: cancha --}}
                <div class="col-xl-9 col-lg-8">
                    <div class="form-section">
                        <div class="form-section-title">
                            <i class="bi bi-grid-3x3-gap"></i> Cancha interactiva
                            <span style="margin-left:auto;font-size:0.72rem;color:#606060;font-weight:400;letter-spacing:0;">
                                Arrastra las fichas para reposicionar
                            </span>
                        </div>

                        <div class="d-flex justify-content-center mt-2">
                            <div class="cancha-wrapper">
                                <div id="cancha" class="cancha">
                                    <div class="linea-mitad"></div>
                                    <div class="circulo-central"></div>
                                    <div class="area area-superior"></div>
                                    <div class="area area-inferior"></div>

                                    @for ($i = 1; $i <= 11; $i++)
                                        @php
                                            $pos = $posiciones->firstWhere('id', 'jugador'.$i);
                                            $px  = $pos['x'] ?? 0;
                                            $py  = $pos['y'] ?? 0;
                                            $tipo = $pos['tipo_jugador_id'] ?? '';
                                        @endphp
                                        <div class="jugador {{ $tipo ? 'tipo-asignado' : '' }}"
                                             id="jugador{{ $i }}"
                                             data-x="{{ $px }}"
                                             data-y="{{ $py }}"
                                             data-tipo="{{ $tipo }}"
                                             style="transform: translate({{ $px }}px, {{ $py }}px);">
                                            <span class="jugador-num">{{ $i }}</span>
                                        </div>
                                    @endfor
                                </div>
                            </div>
                        </div>

                        <input type="hidden" name="posiciones" id="posicionesInput">
                    </div>
                </div>

            </div>
        </form>
    </div>

    {{-- Modal tipo jugador --}}
    <div class="modal fade" id="modalTipoJugador" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-dark">
                <div class="modal-header-custom"
                     style="background:rgba(26,122,60,0.08);border-bottom-color:rgba(26,122,60,0.2);">
                    <div style="display:flex;align-items:center;gap:10px;">
                        <i class="bi bi-person-badge-fill" style="color:#23a352;"></i>
                        <span style="font-weight:600;color:#f0f0eb;">Asignar Tipo de Jugador</span>
                    </div>
                    <button type="button" class="modal-close-btn" data-bs-dismiss="modal">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
                <div class="modal-body-custom">
                    <label class="form-label-custom">Selecciona un tipo</label>
                    <select id="tipoJugadorSelect" class="form-input-custom">
                        <option value="">— Selecciona un tipo —</option>
                        @foreach($tipos as $tipo)
                            <option value="{{ $tipo->id }}">{{ $tipo->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="modal-footer-custom">
                    <button type="button" class="btn-modal-sec" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn-modal-pri" id="guardarTipoBtn">
                        <i class="bi bi-check-lg"></i> Asignar
                    </button>
                </div>
            </div>
        </div>
    </div>

    @push('styles')
    <style>
        .form-section{background:#111;border:1px solid rgba(255,255,255,0.06);border-radius:14px;padding:1.25rem;}
        .form-section-title{font-size:0.72rem;font-weight:600;letter-spacing:0.1em;text-transform:uppercase;
            color:#606060;margin-bottom:1rem;display:flex;align-items:center;gap:6px;}
        .form-section-title i{color:#3a3a3a;}
        .form-label-custom{display:block;font-size:0.78rem;font-weight:500;color:#a0a09a;margin-bottom:5px;}
        .form-input-custom{width:100%;background:#1a1a1a;border:1px solid rgba(255,255,255,0.1);border-radius:8px;
            color:#f0f0eb;font-size:0.875rem;font-family:'DM Sans',sans-serif;padding:0.5rem 0.85rem;
            transition:border-color 0.15s,box-shadow 0.15s;-webkit-appearance:none;}
        .form-input-custom:focus{outline:none;border-color:#1a7a3c;box-shadow:0 0 0 3px rgba(26,122,60,0.2);}
        .form-input-custom::placeholder{color:#3a3a3a;}
        .form-input-custom option{background:#1a1a1a;color:#f0f0eb;}

        .btn-guardar{background:#1a7a3c;border:none;color:#fff;border-radius:10px;padding:0.75rem 1.25rem;
            font-size:0.9rem;font-weight:600;font-family:'DM Sans',sans-serif;cursor:pointer;
            display:inline-flex;align-items:center;justify-content:center;gap:8px;transition:background 0.15s;}
        .btn-guardar:hover{background:#23a352;}
        .btn-limpiar{background:rgba(234,179,8,0.1);border:1px solid rgba(234,179,8,0.25);color:#fde047;
            border-radius:10px;padding:0.75rem 1rem;font-size:0.9rem;cursor:pointer;
            display:inline-flex;align-items:center;justify-content:center;transition:background 0.15s;}
        .btn-limpiar:hover{background:rgba(234,179,8,0.2);}
        .btn-cancelar{background:rgba(220,38,38,0.1);border:1px solid rgba(220,38,38,0.25);color:#f87171;
            border-radius:10px;padding:0.75rem 1rem;font-size:0.9rem;cursor:pointer;
            display:inline-flex;align-items:center;justify-content:center;transition:background 0.15s;text-decoration:none;}
        .btn-cancelar:hover{background:rgba(220,38,38,0.2);color:#f87171;}

        .cancha-wrapper{padding:10px;border-radius:16px;background:linear-gradient(135deg,#14532d,#166534);
            box-shadow:0 15px 40px rgba(0,0,0,.5);}
        .cancha{width:560px;height:760px;
            background:repeating-linear-gradient(to bottom,#3f9c48 0px,#3f9c48 40px,#34853d 40px,#34853d 80px);
            border:3px solid #fff;border-radius:12px;position:relative;overflow:hidden;}
        .linea-mitad{position:absolute;top:50%;left:0;width:100%;height:2px;background:#fff;transform:translateY(-50%);}
        .circulo-central{position:absolute;width:90px;height:90px;border:2px solid #fff;border-radius:50%;
            top:50%;left:50%;transform:translate(-50%,-50%);}
        .area{position:absolute;width:150px;height:110px;border:2px solid #fff;
            left:50%;transform:translateX(-50%);border-radius:16px;}
        .area-superior{top:0;border-bottom:none;}
        .area-inferior{bottom:0;border-top:none;}

        .jugador{width:48px;height:48px;border-radius:50%;
            background:radial-gradient(circle at 30% 30%,#38bdf8,#1d4ed8);
            position:absolute;top:10px;left:10px;cursor:grab;
            box-shadow:0 4px 12px rgba(0,0,0,0.4);border:2px solid rgba(255,255,255,0.3);
            display:flex;align-items:center;justify-content:center;
            transition:box-shadow 0.2s,background 0.3s;}
        .jugador:hover{box-shadow:0 6px 16px rgba(0,0,0,0.5);}
        .jugador.dragging{box-shadow:0 8px 24px rgba(0,0,0,0.6);z-index:999;cursor:grabbing;}
        .jugador.tipo-asignado{background:radial-gradient(circle at 30% 30%,#4ade80,#16a34a);}
        .jugador-num{font-size:0.7rem;font-weight:700;color:#fff;pointer-events:none;
            text-shadow:0 1px 2px rgba(0,0,0,0.5);}

        .modal-dark{background:#161616!important;border:1px solid rgba(255,255,255,0.08)!important;border-radius:16px!important;}
        .modal-header-custom{display:flex;align-items:center;justify-content:space-between;padding:1.25rem 1.5rem;border-bottom:1px solid rgba(255,255,255,0.06);}
        .modal-body-custom{padding:1.5rem;}
        .modal-footer-custom{padding:1rem 1.5rem;border-top:1px solid rgba(255,255,255,0.06);display:flex;justify-content:flex-end;gap:8px;}
        .modal-close-btn{background:transparent;border:1px solid rgba(255,255,255,0.1);color:#606060;border-radius:8px;
            width:32px;height:32px;display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:0.8rem;}
        .modal-close-btn:hover{color:#f87171;border-color:rgba(220,38,38,0.3);}
        .btn-modal-sec{background:transparent;border:1px solid rgba(255,255,255,0.1);color:#a0a09a;border-radius:8px;
            padding:0.5rem 1rem;font-size:0.875rem;font-family:'DM Sans',sans-serif;cursor:pointer;}
        .btn-modal-sec:hover{background:rgba(255,255,255,0.06);color:#f0f0eb;}
        .btn-modal-pri{background:#1a7a3c;border:none;color:#fff;border-radius:8px;padding:0.5rem 1.25rem;
            font-size:0.875rem;font-family:'DM Sans',sans-serif;font-weight:500;cursor:pointer;
            display:inline-flex;align-items:center;gap:6px;transition:background 0.15s;}
        .btn-modal-pri:hover{background:#23a352;}
    </style>
    @endpush

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/interactjs/dist/interact.min.js"></script>
    <script>
        const posicionesInput = document.getElementById('posicionesInput');
        const modalTipo       = new bootstrap.Modal(document.getElementById('modalTipoJugador'));
        const tipoSelect      = document.getElementById('tipoJugadorSelect');
        const guardarTipoBtn  = document.getElementById('guardarTipoBtn');
        const limpiarBtn      = document.getElementById('limpiarBtn');
        let jugadorSeleccionado = null;

        interact('.jugador').draggable({
            inertia: true,
            modifiers: [interact.modifiers.restrictRect({ restriction: '#cancha', endOnly: true })],
            listeners: {
                start(e) { e.target.classList.add('dragging'); },
                move(e) {
                    const t = e.target;
                    const x = (parseFloat(t.getAttribute('data-x')) || 0) + e.dx;
                    const y = (parseFloat(t.getAttribute('data-y')) || 0) + e.dy;
                    t.style.transform = `translate(${x}px, ${y}px)`;
                    t.setAttribute('data-x', x);
                    t.setAttribute('data-y', y);
                },
                end(e) {
                    e.target.classList.remove('dragging');
                    jugadorSeleccionado = e.target;
                    tipoSelect.value = jugadorSeleccionado.getAttribute('data-tipo') || '';
                    modalTipo.show();
                }
            }
        });

        guardarTipoBtn.addEventListener('click', () => {
            if (jugadorSeleccionado && tipoSelect.value) {
                jugadorSeleccionado.setAttribute('data-tipo', tipoSelect.value);
                jugadorSeleccionado.classList.add('tipo-asignado');
                modalTipo.hide();
                guardarPosiciones();
            }
        });

        function guardarPosiciones() {
            const posiciones = [];
            document.querySelectorAll('.jugador').forEach(j => {
                posiciones.push({
                    id: j.id,
                    x: parseFloat(j.getAttribute('data-x')) || 0,
                    y: parseFloat(j.getAttribute('data-y')) || 0,
                    tipo_jugador_id: j.getAttribute('data-tipo') || null
                });
            });
            posicionesInput.value = JSON.stringify(posiciones);
        }

        limpiarBtn.addEventListener('click', () => {
            document.querySelectorAll('.jugador').forEach(j => {
                j.style.transform = '';
                j.setAttribute('data-x', 0);
                j.setAttribute('data-y', 0);
                j.setAttribute('data-tipo', '');
                j.classList.remove('tipo-asignado');
            });
            posicionesInput.value = '[]';
        });

        document.getElementById('alineacionForm').addEventListener('submit', guardarPosiciones);
    </script>
    @endpush

</x-app-layout>