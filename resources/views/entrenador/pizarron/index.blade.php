<x-entrenador-layout>
    <x-slot name="header">
        <h2 class="fw-bold text-white">
            <i class="bi bi-easel2-fill me-2"></i> Pizarrón Táctico
        </h2>
    </x-slot>

    <div class="container-fluid p-0">
        <div class="pizarron-wrapper">

            {{-- ── TOOLBAR IZQUIERDA ───────────────────────── --}}
            <div class="toolbar-izq">

                <div class="tool-group-label">Herramientas</div>

                <button class="tool-btn active" id="tool-select" title="Seleccionar / Mover" onclick="setTool('select')">
                    <i class="bi bi-cursor-fill"></i>
                </button>
                <button class="tool-btn" id="tool-arrow" title="Dibujar flecha" onclick="setTool('arrow')">
                    <i class="bi bi-arrow-up-right"></i>
                </button>
                <button class="tool-btn" id="tool-curve" title="Flecha curva" onclick="setTool('curve')">
                    <i class="bi bi-bezier2"></i>
                </button>
                <button class="tool-btn" id="tool-zone" title="Zona coloreada" onclick="setTool('zone')">
                    <i class="bi bi-square-half"></i>
                </button>

                <div class="tool-divider"></div>
                <div class="tool-group-label">Color flecha</div>

                @foreach(['#ffffff','#60a5fa','#f87171','#fde047','#4ade80','#f97316'] as $color)
                <button class="color-btn {{ $color === '#ffffff' ? 'active' : '' }}"
                        style="background:{{ $color }};"
                        onclick="setColor('{{ $color }}')"></button>
                @endforeach

                <div class="tool-divider"></div>
                <div class="tool-group-label">Zona</div>

                @foreach([
                    ['#ef444450','Presión','#ef4444'],
                    ['#3b82f650','Posesión','#3b82f6'],
                    ['#22c55e50','Zona segura','#22c55e'],
                    ['#f59e0b50','Alerta','#f59e0b'],
                ] as [$bg, $lbl, $border])
                <button class="zona-btn" style="background:{{ $bg }};border:2px solid {{ $border }};"
                        onclick="setZona('{{ $bg }}','{{ $border }}','{{ $lbl }}')"
                        title="{{ $lbl }}"></button>
                @endforeach

                <div class="tool-divider"></div>
                <div class="tool-group-label">Acciones</div>

                <button class="tool-btn danger" title="Deshacer" onclick="deshacer()">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </button>
                <button class="tool-btn danger" title="Limpiar todo" onclick="limpiarTodo()">
                    <i class="bi bi-trash3"></i>
                </button>
                <button class="tool-btn success" title="Guardar imagen" onclick="guardarImagen()">
                    <i class="bi bi-download"></i>
                </button>

            </div>

            {{-- ── CANCHA CENTRAL ──────────────────────────── --}}
            <div class="cancha-container">
                <div class="cancha-wrapper-piz" id="canchaWrapper">
                    {{-- Canvas de dibujo (encima) --}}
                    <canvas id="drawCanvas"></canvas>

                    {{-- Cancha SVG (fondo) --}}
                    <div class="cancha-piz" id="canchaField">
                        {{-- Líneas de la cancha --}}
                        <div class="cp-linea-media"></div>
                        <div class="cp-circulo"></div>
                        <div class="cp-area cp-area-sup"></div>
                        <div class="cp-area cp-area-inf"></div>
                        <div class="cp-area-chica cp-area-chica-sup"></div>
                        <div class="cp-area-chica cp-area-chica-inf"></div>
                        <div class="cp-punto-penal cp-punto-sup"></div>
                        <div class="cp-punto-penal cp-punto-inf"></div>

                        {{-- Jugadores del equipo --}}
                        @php
                            $equipo   = Auth::user()->equipo;
                            $jugadores = $equipo
                                ? \App\Models\Jugador::with('tipoJugador')
                                    ->where('equipo_id', $equipo->id)
                                    ->get()
                                : collect();
                        @endphp

                        @foreach($jugadores->take(11) as $index => $jugador)
                        @php
                            // Posiciones por defecto en grid 3x4
                            $posDefecto = [
                                ['left'=>'50%','top'=>'88%'],   // Portero
                                ['left'=>'20%','top'=>'72%'],   // Def izq
                                ['left'=>'38%','top'=>'72%'],   // Def cent 1
                                ['left'=>'62%','top'=>'72%'],   // Def cent 2
                                ['left'=>'80%','top'=>'72%'],   // Def der
                                ['left'=>'20%','top'=>'52%'],   // Med izq
                                ['left'=>'50%','top'=>'52%'],   // Med cent
                                ['left'=>'80%','top'=>'52%'],   // Med der
                                ['left'=>'25%','top'=>'30%'],   // Del izq
                                ['left'=>'50%','top'=>'25%'],   // Del cent
                                ['left'=>'75%','top'=>'30%'],   // Del der
                            ];
                            $pos = $posDefecto[$index] ?? ['left'=>'50%','top'=>'50%'];
                        @endphp
                        <div class="jugador-piz" id="jug_{{ $jugador->id }}"
                             style="left:{{ $pos['left'] }};top:{{ $pos['top'] }};"
                             data-nombre="{{ $jugador->nombre }}"
                             data-id="{{ $jugador->id }}">
                            @if($jugador->foto)
                                <img src="{{ asset('storage/'.$jugador->foto) }}" alt="{{ $jugador->nombre }}">
                            @else
                                <span>{{ substr($jugador->nombre,0,2) }}</span>
                            @endif
                            <div class="jugador-piz-nombre">{{ explode(' ', $jugador->nombre)[0] }}</div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- ── PANEL DERECHO ──────────────────────────── --}}
            <div class="panel-der">

                {{-- Banca --}}
                <div class="panel-section">
                    <div class="panel-title"><i class="bi bi-person-lines-fill"></i> Banca</div>
                    <div class="banca-piz" id="bancaPiz">
                        @foreach($jugadores->slice(11) as $jugador)
                        <div class="bench-piz" data-nombre="{{ $jugador->nombre }}" data-id="{{ $jugador->id }}">
                            <div class="bench-piz-avatar">
                                @if($jugador->foto)
                                    <img src="{{ asset('storage/'.$jugador->foto) }}" alt="{{ $jugador->nombre }}">
                                @else
                                    <span>{{ substr($jugador->nombre,0,2) }}</span>
                                @endif
                            </div>
                            <div>
                                <div style="font-size:0.75rem;font-weight:600;color:#f0f0eb;">{{ $jugador->nombre }}</div>
                                <div style="font-size:0.65rem;color:#606060;">{{ $jugador->tipoJugador?->nombre ?? '—' }}</div>
                            </div>
                        </div>
                        @endforeach
                        @if($jugadores->count() <= 11)
                            <div style="font-size:0.75rem;color:#3a3a3a;text-align:center;padding:1rem 0;">
                                Sin jugadores en banca
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Instrucciones --}}
                <div class="panel-section">
                    <div class="panel-title"><i class="bi bi-chat-left-text"></i> Instrucción táctica</div>
                    <textarea id="instruccionTexto" class="instruccion-textarea"
                              placeholder="Escribe una instrucción táctica general...&#10;&#10;Ej: Presión alta en campo rival, salida en corto desde portero, extremos pegados a la línea..."></textarea>
                    <div style="font-size:0.68rem;color:#3a3a3a;margin-top:4px;">
                        Se incluirá al guardar la imagen
                    </div>
                </div>

                {{-- Info cancha --}}
                <div class="panel-section">
                    <div class="panel-title"><i class="bi bi-info-circle"></i> Leyenda</div>
                    <div style="display:flex;flex-direction:column;gap:6px;">
                        @foreach([
                            ['#ef4444','Zona de presión'],
                            ['#3b82f6','Zona de posesión'],
                            ['#22c55e','Zona segura'],
                            ['#f59e0b','Zona de alerta'],
                        ] as [$c, $l])
                        <div style="display:flex;align-items:center;gap:8px;">
                            <div style="width:14px;height:14px;border-radius:3px;background:{{ $c }}50;border:1.5px solid {{ $c }};flex-shrink:0;"></div>
                            <span style="font-size:0.75rem;color:#a0a09a;">{{ $l }}</span>
                        </div>
                        @endforeach
                        <div style="display:flex;align-items:center;gap:8px;margin-top:4px;">
                            <i class="bi bi-arrow-up-right" style="color:#fff;font-size:0.8rem;"></i>
                            <span style="font-size:0.75rem;color:#a0a09a;">Flecha de movimiento</span>
                        </div>
                    </div>
                </div>

                {{-- Guardar --}}
                <button class="btn-guardar-piz" onclick="guardarImagen()">
                    <i class="bi bi-download"></i> Guardar como imagen
                </button>

            </div>
        </div>
    </div>

    @push('styles')
    <style>
        /* ── Layout ───────────────────────────────────────── */
        .pizarron-wrapper {
            display: flex;
            height: calc(100vh - 56px);
            overflow: hidden;
            background: #0d0d0d;
        }

        /* ── Toolbar izquierda ────────────────────────────── */
        .toolbar-izq {
            width: 58px;
            background: #111;
            border-right: 1px solid rgba(255,255,255,0.06);
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 0.75rem 0;
            gap: 4px;
            overflow-y: auto;
            flex-shrink: 0;
        }
        .tool-group-label {
            font-size: 0.5rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #3a3a3a;
            margin: 4px 0 2px;
            text-align: center;
        }
        .tool-divider {
            width: 32px;
            height: 1px;
            background: rgba(255,255,255,0.06);
            margin: 4px 0;
        }
        .tool-btn {
            width: 36px; height: 36px;
            border-radius: 8px;
            background: transparent;
            border: 1px solid rgba(255,255,255,0.08);
            color: #606060;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.9rem;
            cursor: pointer;
            transition: background 0.15s, color 0.15s, border-color 0.15s;
        }
        .tool-btn:hover { background: rgba(255,255,255,0.08); color: #f0f0eb; }
        .tool-btn.active { background: rgba(30,64,175,0.25); border-color: rgba(96,165,250,0.4); color: #60a5fa; }
        .tool-btn.danger:hover { background: rgba(220,38,38,0.15); border-color: rgba(220,38,38,0.3); color: #f87171; }
        .tool-btn.success:hover { background: rgba(22,163,74,0.15); border-color: rgba(22,163,74,0.3); color: #4ade80; }

        .color-btn {
            width: 24px; height: 24px;
            border-radius: 50%;
            border: 2px solid rgba(255,255,255,0.1);
            cursor: pointer;
            transition: transform 0.15s, border-color 0.15s;
        }
        .color-btn:hover, .color-btn.active {
            transform: scale(1.2);
            border-color: rgba(255,255,255,0.5);
        }
        .zona-btn {
            width: 36px; height: 24px;
            border-radius: 6px;
            cursor: pointer;
            transition: transform 0.15s;
        }
        .zona-btn:hover { transform: scale(1.1); }

        /* ── Cancha central ───────────────────────────────── */
        .cancha-container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #0d0d0d;
            overflow: hidden;
            padding: 1rem;
        }
        .cancha-wrapper-piz {
            position: relative;
            width: 520px;
            height: 720px;
        }
        #drawCanvas {
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            z-index: 20;
            border-radius: 14px;
            pointer-events: none;
        }
        .cancha-piz {
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background:
                repeating-linear-gradient(to bottom,
                    #2d7a35 0px, #2d7a35 40px,
                    #286e2f 40px, #286e2f 80px);
            border: 3px solid rgba(255,255,255,0.8);
            border-radius: 14px;
            overflow: hidden;
            z-index: 1;
        }
        /* Elementos de la cancha */
        .cp-linea-media { position:absolute;top:50%;left:0;width:100%;height:2px;background:rgba(255,255,255,0.7);transform:translateY(-50%); }
        .cp-circulo { position:absolute;width:90px;height:90px;border:2px solid rgba(255,255,255,0.7);border-radius:50%;top:50%;left:50%;transform:translate(-50%,-50%); }
        .cp-area { position:absolute;border:2px solid rgba(255,255,255,0.7);left:50%;transform:translateX(-50%);width:200px;height:110px; }
        .cp-area-sup { top:0;border-bottom:none;border-radius:0 0 10px 10px; }
        .cp-area-inf { bottom:0;border-top:none;border-radius:10px 10px 0 0; }
        .cp-area-chica { position:absolute;border:2px solid rgba(255,255,255,0.7);left:50%;transform:translateX(-50%);width:100px;height:50px; }
        .cp-area-chica-sup { top:0;border-bottom:none; }
        .cp-area-chica-inf { bottom:0;border-top:none; }
        .cp-punto-penal { position:absolute;width:6px;height:6px;background:rgba(255,255,255,0.7);border-radius:50%;left:50%;transform:translateX(-50%); }
        .cp-punto-sup { top:80px; }
        .cp-punto-inf { bottom:80px; }

        /* Jugadores en cancha */
        .jugador-piz {
            position: absolute;
            width: 60px;
            transform: translate(-50%, -50%);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 3px;
            cursor: grab;
            z-index: 10;
            user-select: none;
        }
        .jugador-piz img,
        .jugador-piz span {
            width: 44px; height: 44px;
            border-radius: 50%;
            object-fit: cover;
            border: 2.5px solid rgba(255,255,255,0.9);
            box-shadow: 0 3px 10px rgba(0,0,0,0.5);
            display: flex; align-items: center; justify-content: center;
            font-size: 0.7rem; font-weight: 700; color: #fff;
            background: radial-gradient(circle at 30% 30%, #3b82f6, #1e3a8a);
        }
        .jugador-piz-nombre {
            font-size: 0.58rem;
            font-weight: 700;
            color: #fff;
            text-shadow: 0 1px 3px rgba(0,0,0,0.9);
            text-align: center;
            background: rgba(0,0,0,0.55);
            padding: 1px 5px;
            border-radius: 4px;
            white-space: nowrap;
            max-width: 58px;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .jugador-piz.dragging-jug { cursor: grabbing; opacity: 0.85; z-index: 30; }
        .jugador-piz.selected-jug img,
        .jugador-piz.selected-jug span {
            box-shadow: 0 0 0 3px #60a5fa, 0 0 12px rgba(96,165,250,0.6);
        }

        /* ── Panel derecho ────────────────────────────────── */
        .panel-der {
            width: 230px;
            background: #111;
            border-left: 1px solid rgba(255,255,255,0.06);
            display: flex;
            flex-direction: column;
            gap: 0;
            overflow-y: auto;
            flex-shrink: 0;
            padding: 1rem 0.85rem;
        }
        .panel-section { margin-bottom: 1.25rem; }
        .panel-title {
            font-size: 0.67rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #606060;
            margin-bottom: 0.6rem;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .banca-piz { display:flex;flex-direction:column;gap:6px;max-height:200px;overflow-y:auto; }
        .bench-piz {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 5px 7px;
            border-radius: 8px;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.06);
            cursor: grab;
        }
        .bench-piz:hover { background: rgba(255,255,255,0.08); border-color: rgba(96,165,250,0.2); }
        .bench-piz-avatar {
            width: 28px; height: 28px;
            border-radius: 50%;
            overflow: hidden;
            border: 1.5px solid rgba(255,255,255,0.15);
            flex-shrink: 0;
            background: rgba(30,64,175,0.3);
            display: flex; align-items: center; justify-content: center;
            font-size: 0.6rem; font-weight: 700; color: #60a5fa;
        }
        .bench-piz-avatar img { width:100%;height:100%;object-fit:cover; }

        .instruccion-textarea {
            width: 100%;
            background: #1a1a1a;
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 8px;
            color: #f0f0eb;
            font-size: 0.78rem;
            font-family: 'DM Sans', sans-serif;
            padding: 0.6rem 0.75rem;
            resize: vertical;
            min-height: 90px;
            line-height: 1.5;
        }
        .instruccion-textarea:focus {
            outline: none;
            border-color: rgba(96,165,250,0.4);
            box-shadow: 0 0 0 2px rgba(96,165,250,0.1);
        }
        .instruccion-textarea::placeholder { color: #3a3a3a; }

        .btn-guardar-piz {
            width: 100%;
            background: rgba(30,64,175,0.2);
            border: 1px solid rgba(96,165,250,0.3);
            color: #60a5fa;
            border-radius: 8px;
            padding: 0.65rem;
            font-size: 0.85rem;
            font-weight: 600;
            font-family: 'DM Sans', sans-serif;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            transition: background 0.15s;
            margin-top: auto;
        }
        .btn-guardar-piz:hover { background: rgba(30,64,175,0.35); }
    </style>
    @endpush

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', () => {

        // ── Estado ──────────────────────────────────────────
        let herramienta  = 'select';
        let colorActual  = '#ffffff';
        let zonaBg       = '#ef444450';
        let zonaBorder   = '#ef4444';
        let zonaLabel    = 'Presión';
        let dibujando    = false;
        let puntoInicio  = null;
        let puntoCurva   = null;
        let historial    = [];

        const canvas  = document.getElementById('drawCanvas');
        const ctx     = canvas.getContext('2d');
        const wrapper = document.getElementById('canchaWrapper');
        const field   = document.getElementById('canchaField');

        // ── Tamaño canvas ────────────────────────────────────
        function resizeCanvas() {
            canvas.width  = wrapper.offsetWidth;
            canvas.height = wrapper.offsetHeight;
            redibujar();
        }
        resizeCanvas();
        window.addEventListener('resize', resizeCanvas);

        // ── Coordenadas relativas al canvas ──────────────────
        function getPos(e) {
            const rect = canvas.getBoundingClientRect();
            const src  = e.touches ? e.touches[0] : e;
            return {
                x: src.clientX - rect.left,
                y: src.clientY - rect.top
            };
        }

        // ── Herramienta activa ───────────────────────────────
        window.setTool = (t) => {
            herramienta = t;
            document.querySelectorAll('.tool-btn').forEach(b => b.classList.remove('active'));
            const btn = document.getElementById('tool-' + t);
            if (btn) btn.classList.add('active');
            canvas.style.cursor = t === 'select' ? 'default' : 'crosshair';
            canvas.style.cursor = t === 'select' ? 'default' : 'crosshair';
            canvas.style.pointerEvents = t === 'select' ? 'none' : 'all';
        };

        window.setColor = (c) => {
            colorActual = c;
            document.querySelectorAll('.color-btn').forEach(b => b.classList.remove('active'));
            event.target.classList.add('active');
        };

        window.setZona = (bg, border, label) => {
            zonaBg = bg; zonaBorder = border; zonaLabel = label;
            setTool('zone');
        };

        // ── Dibujo en canvas ─────────────────────────────────
        canvas.addEventListener('mousedown',  iniciarDibujo);
        canvas.addEventListener('mousemove',  moverDibujo);
        canvas.addEventListener('mouseup',    finalizarDibujo);
        canvas.addEventListener('mouseleave', finalizarDibujo);

        function iniciarDibujo(e) {
            if (herramienta === 'select') return;
            dibujando   = true;
            puntoInicio = getPos(e);
            if (herramienta === 'curve') puntoCurva = null;
        }

        function moverDibujo(e) {
            if (!dibujando || herramienta === 'select') return;
            const pos = getPos(e);
            redibujar();
            if (herramienta === 'arrow') {
                dibujarFlecha(ctx, puntoInicio.x, puntoInicio.y, pos.x, pos.y, colorActual, false);
            } else if (herramienta === 'curve') {
                const mx = (puntoInicio.x + pos.x) / 2;
                const my = (puntoInicio.y + pos.y) / 2 - 60;
                dibujarFlechaCurva(ctx, puntoInicio, {x:mx,y:my}, pos, colorActual, false);
            } else if (herramienta === 'zone') {
                dibujarZona(ctx, puntoInicio.x, puntoInicio.y, pos.x - puntoInicio.x, pos.y - puntoInicio.y, false);
            }
        }

        function finalizarDibujo(e) {
            if (!dibujando || herramienta === 'select') { dibujando = false; return; }
            dibujando = false;
            const pos = getPos(e);
            const dx = Math.abs(pos.x - puntoInicio.x);
            const dy = Math.abs(pos.y - puntoInicio.y);
            if (dx < 5 && dy < 5) return; // click sin movimiento

            if (herramienta === 'arrow') {
                historial.push({ tipo:'arrow', x1:puntoInicio.x, y1:puntoInicio.y, x2:pos.x, y2:pos.y, color:colorActual });
            } else if (herramienta === 'curve') {
                const mx = (puntoInicio.x + pos.x) / 2;
                const my = (puntoInicio.y + pos.y) / 2 - 60;
                historial.push({ tipo:'curve', p1:puntoInicio, cp:{x:mx,y:my}, p2:pos, color:colorActual });
            } else if (herramienta === 'zone') {
                historial.push({ tipo:'zone', x:puntoInicio.x, y:puntoInicio.y,
                    w:pos.x - puntoInicio.x, h:pos.y - puntoInicio.y,
                    bg:zonaBg, border:zonaBorder, label:zonaLabel });
            }
            redibujar();
        }

        // ── Funciones de dibujo ──────────────────────────────
        function dibujarFlecha(c, x1, y1, x2, y2, color, esPreview) {
            const angle    = Math.atan2(y2 - y1, x2 - x1);
            const headLen  = 14;
            c.save();
            c.strokeStyle = color;
            c.fillStyle   = color;
            c.lineWidth   = esPreview ? 2 : 2.5;
            c.globalAlpha = esPreview ? 0.6 : 1;
            c.setLineDash(esPreview ? [6,3] : []);
            c.beginPath();
            c.moveTo(x1, y1);
            c.lineTo(x2, y2);
            c.stroke();
            // Punta
            c.beginPath();
            c.moveTo(x2, y2);
            c.lineTo(x2 - headLen * Math.cos(angle - Math.PI/6), y2 - headLen * Math.sin(angle - Math.PI/6));
            c.lineTo(x2 - headLen * Math.cos(angle + Math.PI/6), y2 - headLen * Math.sin(angle + Math.PI/6));
            c.closePath();
            c.fill();
            c.restore();
        }

        function dibujarFlechaCurva(c, p1, cp, p2, color, esPreview) {
            const t      = 0.9;
            const endX   = (1-t)*(1-t)*p1.x + 2*(1-t)*t*cp.x + t*t*p2.x;
            const endY   = (1-t)*(1-t)*p1.y + 2*(1-t)*t*cp.y + t*t*p2.y;
            const angle  = Math.atan2(p2.y - endY, p2.x - endX);
            const headLen= 14;
            c.save();
            c.strokeStyle = color;
            c.fillStyle   = color;
            c.lineWidth   = esPreview ? 2 : 2.5;
            c.globalAlpha = esPreview ? 0.6 : 1;
            c.setLineDash(esPreview ? [6,3] : []);
            c.beginPath();
            c.moveTo(p1.x, p1.y);
            c.quadraticCurveTo(cp.x, cp.y, p2.x, p2.y);
            c.stroke();
            c.beginPath();
            c.moveTo(p2.x, p2.y);
            c.lineTo(p2.x - headLen * Math.cos(angle - Math.PI/6), p2.y - headLen * Math.sin(angle - Math.PI/6));
            c.lineTo(p2.x - headLen * Math.cos(angle + Math.PI/6), p2.y - headLen * Math.sin(angle + Math.PI/6));
            c.closePath();
            c.fill();
            c.restore();
        }

        function dibujarZona(c, x, y, w, h, esPreview) {
            c.save();
            c.globalAlpha = esPreview ? 0.5 : 0.8;
            c.fillStyle   = zonaBg;
            c.strokeStyle = zonaBorder;
            c.lineWidth   = 2;
            c.setLineDash(esPreview ? [6,3] : []);
            c.beginPath();
            c.roundRect(Math.min(x, x+w), Math.min(y, y+h), Math.abs(w), Math.abs(h), 8);
            c.fill();
            c.stroke();
            c.restore();
        }

        function redibujar() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            historial.forEach(item => {
                if (item.tipo === 'arrow') {
                    dibujarFlecha(ctx, item.x1, item.y1, item.x2, item.y2, item.color, false);
                } else if (item.tipo === 'curve') {
                    dibujarFlechaCurva(ctx, item.p1, item.cp, item.p2, item.color, false);
                } else if (item.tipo === 'zone') {
                    const zBg = zonaBg; const zBorder = zonaBorder;
                    zonaBg = item.bg; zonaBorder = item.border;
                    dibujarZona(ctx, item.x, item.y, item.w, item.h, false);
                    zonaBg = zBg; zonaBorder = zBorder;
                }
            });
        }

        // ── Deshacer ─────────────────────────────────────────
        window.deshacer = () => { historial.pop(); redibujar(); };

        // ── Limpiar ──────────────────────────────────────────
        window.limpiarTodo = () => {
            if (confirm('¿Limpiar todas las flechas y zonas?')) {
                historial = [];
                redibujar();
            }
        };

        // ── Guardar imagen ───────────────────────────────────
        window.guardarImagen = () => {
            html2canvas(wrapper, {
                backgroundColor: '#1a1a1a',
                scale: 2,
                useCORS: true,
                allowTaint: true,
            }).then(canvasFinal => {
                const instruccion = document.getElementById('instruccionTexto').value;
                if (instruccion.trim()) {
                    const ctx2 = canvasFinal.getContext('2d');
                    const padding = 20;
                    const fontSize = 18;
                    ctx2.font = `${fontSize}px DM Sans, sans-serif`;
                    ctx2.fillStyle = 'rgba(0,0,0,0.7)';
                    ctx2.fillRect(0, canvasFinal.height - 80, canvasFinal.width, 80);
                    ctx2.fillStyle = '#f0f0eb';
                    ctx2.fillText('📋 ' + instruccion.substring(0, 80), padding, canvasFinal.height - 45);
                }
                const link = document.createElement('a');
                link.download = 'tactica_{{ $equipo->nombre ?? "fulbo" }}_' + Date.now() + '.png';
                link.href = canvasFinal.toDataURL('image/png');
                link.click();
            });
        };

        // ── Drag jugadores sobre la cancha ───────────────────
        document.querySelectorAll('.jugador-piz').forEach(jug => {
            let isDragging = false;
            let startX, startY, origLeft, origTop;

            jug.addEventListener('mousedown', (e) => {
                if (herramienta !== 'select') return;
                e.preventDefault();
                isDragging = true;
                jug.classList.add('dragging-jug');
                startX = e.clientX;
                startY = e.clientY;
                const rect = field.getBoundingClientRect();
                origLeft = (parseFloat(jug.style.left) / 100) * rect.width;
                origTop  = (parseFloat(jug.style.top)  / 100) * rect.height;

                const onMove = (ev) => {
                    if (!isDragging) return;
                    const dx = ev.clientX - startX;
                    const dy = ev.clientY - startY;
                    const newLeft = Math.max(0, Math.min(rect.width,  origLeft + dx));
                    const newTop  = Math.max(0, Math.min(rect.height, origTop  + dy));
                    jug.style.left = (newLeft / rect.width  * 100) + '%';
                    jug.style.top  = (newTop  / rect.height * 100) + '%';
                };
                const onUp = () => {
                    isDragging = false;
                    jug.classList.remove('dragging-jug');
                    document.removeEventListener('mousemove', onMove);
                    document.removeEventListener('mouseup', onUp);
                };
                document.addEventListener('mousemove', onMove);
                document.addEventListener('mouseup', onUp);
            });
        });

        // ── Cambios: click en banca para intercambiar ─────────
        let jugadorSeleccionadoCancha = null;

        function getAvatarData(elemento) {
            // Si es un bench-piz, buscar dentro del avatar específicamente
            const contenedor = elemento.classList.contains('bench-piz') 
                ? elemento.querySelector('.bench-piz-avatar')
                : elemento;
            
            const img  = contenedor.querySelector('img');
            const span = contenedor.querySelector('span');
            return {
                src:   img  ? img.src  : null,
                alt:   img  ? img.alt  : null,
                texto: span ? span.textContent : null,
                esImg: !!img
            };
        }

        function setAvatarCancha(jug, avatarData, nombre) {
            const contenedor = jug.querySelector('img') || jug.querySelector('span');
            if (avatarData.esImg && avatarData.src) {
                if (contenedor.tagName === 'IMG') {
                    contenedor.src = avatarData.src;
                    contenedor.alt = nombre;
                } else {
                    const img = document.createElement('img');
                    img.src = avatarData.src;
                    img.alt = nombre;
                    contenedor.replaceWith(img);
                }
            } else {
                if (contenedor.tagName === 'SPAN') {
                    contenedor.textContent = nombre.substring(0, 2);
                } else {
                    const span = document.createElement('span');
                    span.textContent = nombre.substring(0, 2);
                    contenedor.replaceWith(span);
                }
            }
            jug.querySelector('.jugador-piz-nombre').textContent = nombre.split(' ')[0];
            jug.dataset.nombre = nombre;
        }

        function setAvatarBanca(bench, avatarData, nombre) {
            // Limpiar y actualizar avatar
            const avatarWrap = bench.querySelector('.bench-piz-avatar');
            avatarWrap.innerHTML = '';
            if (avatarData.esImg && avatarData.src) {
                const img = document.createElement('img');
                img.src = avatarData.src;
                img.alt = nombre;
                avatarWrap.appendChild(img);
            } else {
                const span = document.createElement('span');
                span.textContent = nombre.substring(0, 2);
                avatarWrap.appendChild(span);
            }

            // Actualizar nombre y tipo en la banca
            const divInfo = bench.querySelector('div:not(.bench-piz-avatar)');
            if (divInfo) {
                const nombreEl = divInfo.querySelector('div:first-child');
                if (nombreEl) nombreEl.textContent = nombre;
            }

            bench.dataset.nombre = nombre;
        }

        document.querySelectorAll('.jugador-piz').forEach(jug => {
            jug.addEventListener('click', (e) => {
                if (herramienta !== 'select') return;
                if (jugadorSeleccionadoCancha === jug) {
                    jug.classList.remove('selected-jug');
                    jugadorSeleccionadoCancha = null;
                } else {
                    document.querySelectorAll('.jugador-piz').forEach(j => j.classList.remove('selected-jug'));
                    jug.classList.add('selected-jug');
                    jugadorSeleccionadoCancha = jug;
                }
            });
        });

        document.querySelectorAll('.bench-piz').forEach(bench => {
            bench.addEventListener('click', () => {
                if (herramienta !== 'select' || !jugadorSeleccionadoCancha) return;

                // Guardar datos actuales de ambos ANTES de modificar
                const nombreCancha = String(jugadorSeleccionadoCancha.dataset.nombre);
                const datosCancha  = getAvatarData(jugadorSeleccionadoCancha);

                const nombreBanca  = String(bench.dataset.nombre);
                const datosBanca   = getAvatarData(bench);

                // Intercambiar
                setAvatarCancha(jugadorSeleccionadoCancha, datosBanca, nombreBanca);
                setAvatarBanca(bench, datosCancha, nombreCancha);

                // Limpiar selección
                jugadorSeleccionadoCancha.classList.remove('selected-jug');
                jugadorSeleccionadoCancha = null;
            });
        });
        // Atajo teclado: Z = deshacer
        document.addEventListener('keydown', (e) => {
            if ((e.ctrlKey || e.metaKey) && e.key === 'z') { e.preventDefault(); deshacer(); }
        });
    });
    </script>
    @endpush

</x-entrenador-layout>