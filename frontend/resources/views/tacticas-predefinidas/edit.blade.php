<x-app-layout>
    <x-slot name="header">
        <h2 class="fw-bold text-white">
            <i class="bi bi-pencil-square me-2"></i> Editar Táctica Predefinida
        </h2>
    </x-slot>

    @push('styles')
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.css" rel="stylesheet">
    @endpush

    <div class="container-fluid">

        <form action="{{ route('tacticas-predefinidas.update', $tactica->id) }}" method="POST" id="tacticaForm">
            @csrf
            @method('PUT')

            <div class="row g-4">

                {{-- ═══════════════════════════════
                     COLUMNA IZQUIERDA: formulario
                ═══════════════════════════════ --}}
                <div class="col-xl-4 col-lg-5">

                    {{-- DATOS BÁSICOS --}}
                    <div class="form-section mb-3">
                        <div class="form-section-title">
                            <i class="bi bi-pencil-square"></i> Datos básicos
                        </div>
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label-custom">Nombre de la táctica</label>
                                <input type="text" name="nombre" class="form-input-custom" required
                                       value="{{ $tactica->nombre }}"
                                       placeholder="Ej: Presión alta 4-3-3">
                            </div>
                            <div class="col-12">
                                <label class="form-label-custom">Descripción</label>
                                <textarea name="descripcion" class="form-input-custom" rows="2"
                                          placeholder="Descripción breve de la táctica...">{{ $tactica->descripcion }}</textarea>
                            </div>
                        </div>
                    </div>

                    {{-- LÍNEA DEFENSIVA --}}
                    <div class="form-section mb-3">
                        <div class="form-section-title">
                            <i class="bi bi-shield"></i> Línea defensiva
                        </div>
                        <div id="lineaDefensivaSelector" class="defensa-stepper mb-2">
                            @for($i = 1; $i <= 5; $i++)
                                <div class="step" data-value="{{ $i }}"></div>
                            @endfor
                        </div>
                        <div id="lineaDefensivaTexto" class="linea-texto">Neutral</div>
                        <input type="hidden" name="linea_defensiva" id="lineaDefensivaInput"
                               value="{{ $tactica->linea_defensiva ?? 3 }}">
                    </div>

                    {{-- EQUIPO Y ALINEACIÓN --}}
                    <div class="form-section mb-3">
                        <div class="form-section-title">
                            <i class="bi bi-people"></i> Equipo y Alineación
                        </div>
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label-custom">Equipo</label>
                                <select id="equipo_select" name="equipo_id" class="tom-select-equipo">
                                    <option value="">— Selecciona un equipo —</option>
                                    @foreach($equipos as $equipo)
                                        <option value="{{ $equipo->id }}"
                                                data-img="{{ $equipo->logo ? asset('storage/'.$equipo->logo) : '' }}"
                                                data-nombre="{{ $equipo->nombre }}"
                                                {{ $tactica->equipo_id == $equipo->id ? 'selected' : '' }}>
                                            {{ $equipo->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label-custom">Alineación</label>
                                <select id="alineacion_select" name="alineacion_id" class="form-input-custom">
                                    <option value="">— Selecciona una alineación —</option>
                                    @foreach($alineaciones as $alineacion)
                                        <option value="{{ $alineacion->id }}"
                                            data-posiciones='{{ json_encode(json_decode($alineacion->posiciones, true)) }}'
                                            {{ $tactica->alineacion_id == $alineacion->id ? 'selected' : '' }}>
                                            {{ $alineacion->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- BALÓN PARADO --}}
                    @php
                        $rolesExistentes = $tactica->rolesBalonParado->keyBy('tipo_rol');
                    @endphp
                    <div class="form-section mb-3">
                        <div class="form-section-title">
                            <i class="bi bi-flag"></i> Roles en Balón Parado
                        </div>
                        <div class="row g-3">
                            @foreach([
                                ['rol_faltas',          'bi bi-bullseye',          'Tirador de Faltas',   'faltas'],
                                ['rol_penales',         'bi bi-circle',            'Tirador de Penales',  'penales'],
                                ['rol_corner_derecho',  'bi bi-arrow-right-circle','Córner Derecho',      'corner_derecho'],
                                ['rol_corner_izquierdo','bi bi-arrow-left-circle', 'Córner Izquierdo',    'corner_izquierdo'],
                            ] as [$name, $icon, $label, $tipoRol])
                            @php
                                $rolActual = $rolesExistentes[$tipoRol] ?? null;
                                $jugadorActualId = $rolActual?->jugador_id;
                            @endphp
                            <div class="col-12">
                                <label class="form-label-custom">
                                    <i class="{{ $icon }} me-1" style="color:#606060;"></i>{{ $label }}
                                </label>
                                <select name="{{ $name }}" class="tom-select-jugador rol-balon-parado"
                                        data-jugador-actual="{{ $jugadorActualId }}">
                                    <option value="">— Selecciona equipo primero —</option>
                                    {{-- Si ya hay jugador asignado, pre-cargarlo --}}
                                    @if($jugadorActualId && $rolActual?->jugador)
                                        <option value="{{ $jugadorActualId }}" selected>
                                            {{ $rolActual->jugador->nombre }}
                                        </option>
                                    @endif
                                </select>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- ESTILOS DE JUEGO --}}
                    <div class="form-section mb-3">
                        <div class="form-section-title">
                            <i class="bi bi-diagram-3"></i> Estilos de Juego
                        </div>
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label-custom">
                                    <span style="color:#60a5fa;">⚽</span> Estilo ofensivo
                                </label>
                                <select name="estilo_ofensivo_id" class="form-input-custom">
                                    <option value="">— Selecciona estilo ofensivo —</option>
                                    @foreach($estilosOfensivos as $estilo)
                                        <option value="{{ $estilo->id }}"
                                            {{ $tactica->estilo_ofensivo_id == $estilo->id ? 'selected' : '' }}>
                                            {{ $estilo->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label-custom">
                                    <span style="color:#4ade80;">🛡</span> Estilo defensivo
                                </label>
                                <select name="estilo_defensivo_id" class="form-input-custom">
                                    <option value="">— Selecciona estilo defensivo —</option>
                                    @foreach($estilosDefensivos as $estilo)
                                        <option value="{{ $estilo->id }}"
                                            {{ $tactica->estilo_defensivo_id == $estilo->id ? 'selected' : '' }}>
                                            {{ $estilo->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- BOTONES --}}
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn-guardar flex-fill">
                            <i class="bi bi-save-fill"></i> Guardar Cambios
                        </button>
                        <a href="{{ route('tacticas-predefinidas.index') }}" class="btn-cancelar">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    </div>

                </div>

                {{-- ═══════════════════════════════
                     COLUMNA DERECHA: cancha
                ═══════════════════════════════ --}}
                <div class="col-xl-8 col-lg-7">
                    <div class="form-section h-100">
                        <div class="form-section-title">
                            <i class="bi bi-grid-3x3-gap"></i> Organización en Cancha
                            <span style="margin-left:auto;font-size:0.72rem;color:#606060;font-weight:400;letter-spacing:0;">
                                Click en dos jugadores para intercambiarlos
                            </span>
                        </div>

                        <div class="d-flex justify-content-center align-items-start gap-4 mt-3 flex-wrap">

                            {{-- CANCHA --}}
                            <div class="cancha-wrapper">
                                <div class="cancha" id="cancha">
                                    <div class="linea-media"></div>
                                    <div class="circulo-central"></div>
                                    <div class="area area-superior"></div>
                                    <div class="area area-inferior"></div>
                                </div>
                            </div>

                            {{-- BANCA --}}
                            <div class="banca-panel">
                                <div style="font-size:0.67rem;font-weight:600;letter-spacing:0.1em;text-transform:uppercase;color:#606060;margin-bottom:0.75rem;">
                                    <i class="bi bi-person-lines-fill me-1"></i> Banca
                                </div>
                                <div id="banca" class="banca-vertical"></div>
                            </div>

                        </div>

                        <input type="hidden" name="posiciones" id="posicionesInput"
                               value="{{ is_array($tactica->posiciones) ? json_encode($tactica->posiciones) : $tactica->posiciones }}">
                    </div>
                </div>

            </div>
        </form>
    </div>

    @push('styles')
    <style>
        .form-section {
            background: #111;
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 14px;
            padding: 1.25rem;
        }
        .form-section-title {
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #606060;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .form-section-title i { color: #3a3a3a; }

        .form-label-custom {
            display: block;
            font-size: 0.78rem;
            font-weight: 500;
            color: #a0a09a;
            margin-bottom: 5px;
        }
        .form-input-custom {
            width: 100%;
            background: #1a1a1a;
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
        .form-input-custom option { background: #1a1a1a; color: #f0f0eb; }

        .defensa-stepper { display:flex;justify-content:center;gap:10px;margin-top:4px; }
        .defensa-stepper .step {
            width:28px;height:28px;border-radius:50%;background:rgba(255,255,255,0.08);
            cursor:pointer;transition:0.2s;border:2px solid rgba(255,255,255,0.1);
        }
        .defensa-stepper .step:hover { transform:scale(1.2); }
        .defensa-stepper .step.active { background:#1a7a3c;border-color:#23a352;transform:scale(1.1); }
        .defensa-stepper .step.level-4 { background:#f59e0b!important;border-color:#d97706!important; }
        .defensa-stepper .step.level-5 { background:#dc2626!important;border-color:#b91c1c!important; }
        .linea-texto { text-align:center;font-size:0.8rem;font-weight:500;color:#a0a09a;margin-top:8px; }

        .ts-wrapper .ts-control {
            background:#1a1a1a!important;border:1px solid rgba(255,255,255,0.1)!important;
            border-radius:8px!important;padding:0.5rem 0.85rem!important;
            min-height:38px!important;color:#f0f0eb!important;
        }
        .ts-wrapper.focus .ts-control { border-color:#1a7a3c!important;box-shadow:0 0 0 3px rgba(26,122,60,0.2)!important; }
        .ts-dropdown {
            background:#1a1a1a!important;border:1px solid rgba(255,255,255,0.1)!important;
            border-radius:8px!important;box-shadow:0 8px 24px rgba(0,0,0,0.5)!important;margin-top:2px!important;
        }
        .ts-dropdown .option { color:#a0a09a!important; }
        .ts-dropdown .option:hover,.ts-dropdown .option.active { background:rgba(26,122,60,0.15)!important;color:#f0f0eb!important; }
        .ts-dropdown .active .jugador-nombre,.ts-dropdown .active .equipo-nombre { color:#f0f0eb!important; }
        .ts-dropdown .active .jugador-posicion { color:#a0a09a!important; }
        .ts-wrapper .ts-control .item { color:#f0f0eb!important; }
        .ts-wrapper .ts-control input { color:#f0f0eb!important; }
        .ts-wrapper .ts-control input::placeholder { color:#3a3a3a!important; }
        .ts-dropdown .option { display:flex;align-items:center;padding:8px 12px;gap:10px; }
        .equipo-logo { width:22px;height:22px;border-radius:50%;object-fit:cover;border:1px solid rgba(255,255,255,0.1); }
        .equipo-nombre { font-weight:500;font-size:0.875rem; }
        .jugador-foto { width:30px;height:30px;border-radius:50%;object-fit:cover;border:1px solid rgba(255,255,255,0.1); }
        .jugador-nombre { font-weight:600;font-size:0.875rem; }
        .jugador-posicion { font-size:0.75rem;color:#606060; }
        .jugador-info { display:flex;flex-direction:column;line-height:1.2; }
        .ts-dropdown .item { display:flex;align-items:center;gap:8px; }

        .btn-guardar {
            background:#1a7a3c;border:none;color:#fff;border-radius:10px;
            padding:0.75rem 1.5rem;font-size:0.95rem;font-weight:600;
            font-family:'DM Sans',sans-serif;cursor:pointer;
            display:inline-flex;align-items:center;justify-content:center;gap:8px;
            transition:background 0.15s,transform 0.1s;
        }
        .btn-guardar:hover { background:#23a352;transform:translateY(-1px); }
        .btn-cancelar {
            background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.1);
            color:#a0a09a;border-radius:10px;padding:0.75rem 1rem;
            font-size:0.95rem;display:inline-flex;align-items:center;justify-content:center;
            text-decoration:none;transition:background 0.15s,color 0.15s;
        }
        .btn-cancelar:hover { background:rgba(220,38,38,0.15);border-color:rgba(220,38,38,0.3);color:#f87171; }

        .cancha-wrapper {
            padding:10px;border-radius:16px;
            background:linear-gradient(135deg,#14532d,#166534);
            box-shadow:0 15px 40px rgba(0,0,0,.5);
        }
        .cancha {
            position:relative;width:560px;height:760px;
            background:repeating-linear-gradient(to bottom,#3f9c48 0px,#3f9c48 40px,#34853d 40px,#34853d 80px);
            border:3px solid #fff;border-radius:12px;overflow:hidden;
        }
        .linea-media,.circulo-central,.area { position:absolute;border:2px solid rgba(255,255,255,0.7); }
        .linea-media { top:50%;width:100%;height:2px;transform:translateY(-50%); }
        .circulo-central { width:80px;height:80px;border-radius:50%;top:50%;left:50%;transform:translate(-50%,-50%); }
        .area { width:130px;height:90px;left:50%;transform:translateX(-50%);border-radius:16px; }
        .area-superior { top:0;border-bottom:none; }
        .area-inferior { bottom:0;border-top:none; }

        .player-dot {
            position:absolute;width:70px;transform:translate(-50%,-50%);
            display:flex;flex-direction:column;align-items:center;gap:4px;
            cursor:pointer;transition:transform .15s;
        }
        .player-dot:hover { transform:translate(-50%,-50%) scale(1.08); }
        .player-avatar {
            width:48px;height:48px;border-radius:50%;border:2px solid #fff;
            background:radial-gradient(circle at 30% 30%,#38bdf8,#1d4ed8);
            display:flex;align-items:center;justify-content:center;overflow:hidden;
            box-shadow:0 4px 10px rgba(0,0,0,.4);font-size:0.7rem;font-weight:700;color:#fff;
        }
        .player-avatar img { width:100%;height:100%;object-fit:cover; }
        .player-avatar.empty { background:radial-gradient(circle at 30% 30%,#4b5563,#1f2937); }
        .player-name {
            font-size:0.65rem;font-weight:600;color:#f9fafb;text-align:center;
            text-shadow:0 1px 2px rgba(0,0,0,.8);white-space:nowrap;overflow:hidden;
            text-overflow:ellipsis;max-width:68px;
        }
        .player-dot.selected-player .player-avatar { box-shadow:0 0 0 3px #d4f53c,0 0 14px rgba(212,245,60,.6); }

        .banca-panel {
            min-width:200px;max-width:220px;background:#111;
            border:1px solid rgba(255,255,255,0.06);border-radius:12px;padding:1rem;
        }
        .banca-vertical { display:flex;flex-direction:column;gap:6px;max-height:720px;overflow-y:auto; }
        .bench-player {
            display:flex;align-items:center;gap:9px;padding:6px 8px;border-radius:8px;
            background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.06);
            cursor:pointer;transition:background .15s,transform .1s;
        }
        .bench-player:hover { background:rgba(255,255,255,0.08);transform:translateY(-1px); }
        .bench-player.selected-player { border-color:rgba(212,245,60,0.4);background:rgba(212,245,60,0.06); }
        .bench-avatar {
            width:30px;height:30px;border-radius:50%;border:1.5px solid rgba(255,255,255,0.15);
            overflow:hidden;display:flex;align-items:center;justify-content:center;
            background:rgba(255,255,255,0.08);color:#a0a09a;font-size:0.65rem;font-weight:700;
        }
        .bench-avatar img { width:100%;height:100%;object-fit:cover; }
        .bench-name { font-size:0.75rem;font-weight:600;color:#f0f0eb;line-height:1.2; }
        .bench-role { font-size:0.65rem;color:#606060; }
        .bench-info { display:flex;flex-direction:column; }

        @media (max-width:992px) {
            .cancha { width:300px;height:420px; }
        }
    </style>
    @endpush

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const STORAGE_URL = "{{ asset('storage') }}/";
            const JUGADORES   = @json($jugadores);

            // Posiciones guardadas de la táctica actual
            const POSICIONES_ACTUALES = @json(
                is_array($tactica->posiciones)
                    ? $tactica->posiciones
                    : json_decode($tactica->posiciones, true) ?? []
            );

            const EQUIPO_ID_ACTUAL    = {{ $tactica->equipo_id ?? 'null' }};
            const ALINEACION_ID_ACTUAL= {{ $tactica->alineacion_id ?? 'null' }};

            let equipoSelectTom = null;
            let jugadorSelects  = {};
            let jugadoresEquipoActual = [];
            let seleccionado = null;
            let canchaInicializada = false;

            const cancha          = document.getElementById('cancha');
            const bancaDiv        = document.getElementById('banca');
            const posicionesInput = document.getElementById('posicionesInput');
            const equipoSelect    = document.getElementById('equipo_select');
            const alineacionSelect= document.getElementById('alineacion_select');

            // ── TomSelect equipo ──────────────────────────────────
            equipoSelectTom = new TomSelect(equipoSelect, {
                render: {
                    option: (d, e) => `<div class="option">
                        ${d.img ? `<img src="${d.img}" class="equipo-logo">` : ''}
                        <span class="equipo-nombre">${e(d.text)}</span></div>`,
                    item: (d, e) => `<div style="display:flex;align-items:center;gap:7px;">
                        ${d.img ? `<img src="${d.img}" class="equipo-logo">` : ''}
                        <span>${e(d.text)}</span></div>`
                },
                onChange: v => actualizarDropdowns(v)
            });

            // ── TomSelect jugadores ───────────────────────────────
            document.querySelectorAll('.tom-select-jugador').forEach(sel => {
                const jugadorActual = sel.dataset.jugadorActual || null;
                jugadorSelects[sel.name] = new TomSelect(sel, {
                    render: {
                        option: (d, e) => {
                            const foto = d.foto ? STORAGE_URL + d.foto : '';
                            return `<div class="option">
                                ${foto ? `<img src="${foto}" class="jugador-foto">` :
                                    `<div class="jugador-foto" style="background:#2e2e2e;display:flex;align-items:center;justify-content:center;color:#a0a09a;font-weight:700;">${e(d.text).charAt(0)}</div>`}
                                <div class="jugador-info">
                                    <span class="jugador-nombre">${e(d.text)}</span>
                                    ${d.posicion ? `<span class="jugador-posicion">${d.posicion}</span>` : ''}
                                </div></div>`;
                        },
                        item: (d, e) => {
                            const foto = d.foto ? STORAGE_URL + d.foto : '';
                            return `<div style="display:flex;align-items:center;gap:7px;">
                                ${foto ? `<img src="${foto}" style="width:22px;height:22px;border-radius:50%;object-fit:cover;">` : ''}
                                <span>${e(d.text)}</span></div>`;
                        }
                    },
                    maxItems: 1,
                    allowEmptyOption: true
                });
                // Si no hay equipo, deshabilitar
                if (!EQUIPO_ID_ACTUAL) jugadorSelects[sel.name].disable();
            });

            // ── Actualizar dropdowns jugadores ────────────────────
            function actualizarDropdowns(equipoId, mantenerValores = false) {
                if (!equipoId) {
                    Object.values(jugadorSelects).forEach(ts => { ts.clear(); ts.clearOptions(); ts.disable(); });
                    return;
                }
                jugadoresEquipoActual = JUGADORES.filter(j => j.equipo_id == equipoId);
                const opts = jugadoresEquipoActual.map(j => ({
                    value: j.id, text: j.nombre,
                    foto: j.foto || null,
                    posicion: j.tipo?.nombre || ''
                }));

                Object.entries(jugadorSelects).forEach(([name, ts]) => {
                    const valorActual = ts.getValue();
                    ts.clearOptions();
                    ts.enable();
                    ts.addOptions(opts);
                    // Mantener valor si sigue siendo válido
                    if (valorActual && jugadoresEquipoActual.some(j => j.id == valorActual)) {
                        ts.setValue(valorActual, true);
                    } else {
                        ts.clear();
                    }
                });

                refrescarCancha();
            }

            // ── Cancha ────────────────────────────────────────────
            function parsePosiciones(raw) {
                if (!raw) return [];
                try { return Array.isArray(raw) ? raw : JSON.parse(raw.replaceAll('&quot;', '"')); }
                catch { return []; }
            }

            function seleccionar(elem) {
                if (!seleccionado) { seleccionado = elem; elem.classList.add('selected-player'); return; }
                if (seleccionado === elem) { elem.classList.remove('selected-player'); seleccionado = null; return; }
                intercambiar(seleccionado, elem);
                seleccionado.classList.remove('selected-player');
                elem.classList.remove('selected-player');
                seleccionado = null;
            }

            function renderDot(dot) {
                const id     = dot.dataset.jugadorId;
                const nombre = dot.dataset.nombre || '';
                const foto   = dot.dataset.foto || null;
                let av = `<div class="player-avatar${!id?' empty':''}">`;
                if (id && foto) av += `<img src="${STORAGE_URL}${foto}" alt="${nombre}">`;
                else if (id)    av += `<span>${nombre.split(' ').map(p=>p[0]).join('').substring(0,2).toUpperCase()}</span>`;
                else            av += `<i class="bi bi-person-fill" style="font-size:1.2rem;color:#606060;"></i>`;
                av += `</div>`;
                dot.innerHTML = av + `<div class="player-name">${id ? nombre : ''}</div>`;
            }

            function renderBench(card) {
                const id     = card.dataset.jugadorId;
                const nombre = card.dataset.nombre || '';
                const foto   = card.dataset.foto || null;
                let av = `<div class="bench-avatar">`;
                if (id && foto) av += `<img src="${STORAGE_URL}${foto}" alt="${nombre}">`;
                else            av += `<span>${nombre.split(' ').map(p=>p[0]).join('').substring(0,2).toUpperCase()}</span>`;
                av += `</div>`;
                card.innerHTML = av + `<div class="bench-info"><span class="bench-name">${nombre}</span><span class="bench-role">Suplente</span></div>`;
            }

            function intercambiar(a, b) {
                const tmp = { jugadorId:a.dataset.jugadorId, tipo:a.dataset.tipo, nombre:a.dataset.nombre, foto:a.dataset.foto };
                a.dataset.jugadorId = b.dataset.jugadorId; a.dataset.nombre = b.dataset.nombre;
                a.dataset.tipo = b.dataset.tipo; a.dataset.foto = b.dataset.foto;
                b.dataset.jugadorId = tmp.jugadorId; b.dataset.nombre = tmp.nombre;
                b.dataset.tipo = tmp.tipo; b.dataset.foto = tmp.foto;
                if (a.classList.contains('player-dot')) renderDot(a); else renderBench(a);
                if (b.classList.contains('player-dot')) renderDot(b); else renderBench(b);
                actualizarJSON();
            }

            function actualizarJSON() {
                const data = [];
                cancha.querySelectorAll('.player-dot').forEach(dot => {
                    data.push({
                        x: parseFloat(dot.style.left),
                        y: parseFloat(dot.style.top),
                        tipo_jugador_id: dot.dataset.tipo ? parseInt(dot.dataset.tipo) : null,
                        jugador_id: dot.dataset.jugadorId ? parseInt(dot.dataset.jugadorId) : null,
                        nombre: dot.dataset.nombre
                    });
                });
                posicionesInput.value = JSON.stringify(data);
            }

            function mostrarAlineacion(posiciones, usarPosicionesGuardadas = false) {
                cancha.querySelectorAll('.player-dot').forEach(n => n.remove());
                bancaDiv.innerHTML = '';
                const usados = new Set();
                const pools  = {};
                jugadoresEquipoActual.forEach(j => {
                    pools[j.tipo_jugador_id] = pools[j.tipo_jugador_id] || [];
                    pools[j.tipo_jugador_id].push(j);
                });
                const W = cancha.offsetWidth, H = cancha.offsetHeight;

                posiciones.forEach(pos => {
                    let x = pos.x, y = pos.y;
                    if (x > 100) {
                        x = (x / 560) * 100;  // 560 = ancho original de la cancha
                    } else if (x <= 1) {
                        x = x * 100;
                    }

                    if (y > 100) {
                        y = (y / 760) * 100;  // 760 = alto original de la cancha
                    } else if (y <= 1) {
                        y = y * 100;
                    }

                    let jugador = null;

                    // Si usamos posiciones guardadas, buscar el jugador por ID guardado
                    if (usarPosicionesGuardadas && pos.jugador_id) {
                        jugador = jugadoresEquipoActual.find(j => j.id == pos.jugador_id && !usados.has(j.id));
                    }

                    // Si no encontramos por ID, buscar por tipo
                    if (!jugador && pos.tipo_jugador_id && pools[pos.tipo_jugador_id]) {
                        while (pools[pos.tipo_jugador_id].length && !jugador) {
                            const c = pools[pos.tipo_jugador_id].shift();
                            if (!usados.has(c.id)) jugador = c;
                        }
                    }

                    // Fallback: cualquier jugador disponible
                    if (!jugador) jugador = jugadoresEquipoActual.find(j => !usados.has(j.id));

                    const dot = document.createElement('div');
                    dot.className = 'player-dot';
                    dot.style.left = `${x}%`;
                    dot.style.top  = `${y}%`;
                    dot.dataset.tipo       = pos.tipo_jugador_id || '';
                    dot.dataset.jugadorId  = jugador?.id || '';
                    dot.dataset.nombre     = jugador?.nombre || '';
                    dot.dataset.foto       = jugador?.foto || '';
                    dot.onclick = () => seleccionar(dot);
                    if (jugador) usados.add(jugador.id);
                    renderDot(dot);
                    cancha.appendChild(dot);
                });

                // Banca
                jugadoresEquipoActual.filter(j => !usados.has(j.id)).forEach(j => {
                    const card = document.createElement('div');
                    card.className = 'bench-player';
                    card.dataset.jugadorId = j.id;
                    card.dataset.nombre    = j.nombre;
                    card.dataset.tipo      = j.tipo_jugador_id;
                    card.dataset.foto      = j.foto || '';
                    card.onclick = () => seleccionar(card);
                    renderBench(card);
                    bancaDiv.appendChild(card);
                });

                actualizarJSON();
            }

            function refrescarCancha() {
                const opt        = alineacionSelect.options[alineacionSelect.selectedIndex];
                const posiciones = parsePosiciones(opt?.dataset.posiciones);
                const equipoId   = equipoSelectTom?.getValue();

                if (equipoId && posiciones.length) {
                    // Primera carga: usar posiciones guardadas de la táctica
                    const usarGuardadas = !canchaInicializada && POSICIONES_ACTUALES.length > 0;
                    const posAUsar = usarGuardadas ? POSICIONES_ACTUALES : posiciones;
                    mostrarAlineacion(posAUsar, usarGuardadas);
                    canchaInicializada = true;
                } else {
                    cancha.querySelectorAll('.player-dot').forEach(n => n.remove());
                    bancaDiv.innerHTML = '';
                    posicionesInput.value = '[]';
                }
            }

            alineacionSelect.onchange = () => {
                canchaInicializada = false; // Al cambiar alineación, resetear
                refrescarCancha();
            };

            // ── Línea defensiva ───────────────────────────────────
            const steps  = document.querySelectorAll('#lineaDefensivaSelector .step');
            const input  = document.getElementById('lineaDefensivaInput');
            const texto  = document.getElementById('lineaDefensivaTexto');
            const textos = { 1:'Muy retrasada', 2:'Retrasada', 3:'Neutral', 4:'Adelantada', 5:'Muy adelantada' };

            function actualizarLinea(v) {
                steps.forEach((s, i) => {
                    s.classList.remove('active', 'level-4', 'level-5');
                    if (i + 1 <= v) s.classList.add('active');
                });
                if (v == 4) steps[3].classList.add('level-4');
                if (v == 5) steps[4].classList.add('level-5');
                input.value = v;
                texto.textContent = textos[v] ?? '';
            }
            steps.forEach(s => s.addEventListener('click', () => actualizarLinea(parseInt(s.dataset.value))));
            actualizarLinea(parseInt(input.value || '3'));

            // ── Inicializar con datos existentes ──────────────────
            if (EQUIPO_ID_ACTUAL) {
                actualizarDropdowns(EQUIPO_ID_ACTUAL);
            }
        });
    </script>
    @endpush

</x-app-layout>