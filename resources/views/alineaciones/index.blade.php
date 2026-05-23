<x-app-layout>

    <x-slot name="header">
        <h2 class="fw-bold text-white">
            <i class="bi bi-collection-play me-2"></i> Alineaciones
        </h2>
    </x-slot>

    <div class="container-fluid">

        {{-- ALERTA --}}
        @if(session('success'))
            <div class="alert alert-dismissible fade show border-0 mb-4"
                 style="background:rgba(22,163,74,0.15);border-left:3px solid #16a34a !important;color:#86efac;">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" style="filter:invert(1);opacity:0.5;"></button>
            </div>
        @endif

        {{-- HEADER --}}
        <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
            <div>
                <div style="font-size:0.72rem;font-weight:600;letter-spacing:0.1em;text-transform:uppercase;color:#606060;">
                    Tácticas & Estrategia
                </div>
                <div style="font-size:1.05rem;font-weight:600;color:#f0f0eb;">
                    Lista de Alineaciones
                    <span style="background:rgba(255,255,255,0.07);border:1px solid rgba(255,255,255,0.1);
                                 color:#a0a09a;font-size:0.75rem;font-weight:400;
                                 padding:2px 10px;border-radius:100px;margin-left:8px;">
                        {{ $alineaciones->count() }} registros
                    </span>
                </div>
            </div>
            <a href="{{ route('alineaciones.create') }}" class="btn-nuevo">
                <i class="bi bi-plus-lg"></i> Nueva Alineación
            </a>
        </div>

        {{-- TABLA --}}
        <div class="tabla-card">
            <table class="tabla-moderna">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th style="text-align:center;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($alineaciones as $alineacion)
                    <tr>
                        <td style="color:#606060;font-size:0.8rem;">{{ $alineacion->id }}</td>

                        <td>
                            <div style="display:flex;align-items:center;gap:10px;">
                                <div style="width:34px;height:34px;border-radius:8px;background:rgba(26,122,60,0.15);
                                            border:1px solid rgba(26,122,60,0.25);display:flex;align-items:center;
                                            justify-content:center;color:#23a352;font-size:1rem;flex-shrink:0;">
                                    <i class="bi bi-collection-play"></i>
                                </div>
                                <span style="font-weight:600;color:#f0f0eb;">{{ $alineacion->nombre }}</span>
                            </div>
                        </td>

                        <td style="color:#606060;font-size:0.875rem;">
                            {{ $alineacion->descripcion ? Str::limit($alineacion->descripcion, 60) : '—' }}
                        </td>

                        <td style="text-align:center;">
                            <div style="display:flex;align-items:center;justify-content:center;gap:6px;">
                                <button class="accion-btn info" title="Ver cancha"
                                        data-bs-toggle="modal" data-bs-target="#modalShow{{ $alineacion->id }}">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <a href="{{ route('alineaciones.edit', $alineacion->id) }}"
                                   class="accion-btn warning" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('alineaciones.destroy', $alineacion->id) }}"
                                      method="POST" class="d-inline delete-form">
                                    @csrf @method('DELETE')
                                    <button type="button" class="accion-btn danger delete-btn" title="Eliminar">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    {{-- ══════════════════════════════════════
                         MODAL SHOW CON CANCHA
                    ══════════════════════════════════════ --}}
                    <div class="modal fade" id="modalShow{{ $alineacion->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-xl modal-dialog-centered">
                            <div class="modal-content modal-dark">

                                {{-- Header --}}
                                <div class="modal-header-custom"
                                     style="background:linear-gradient(135deg,rgba(26,122,60,0.15),rgba(26,122,60,0.05));border-bottom-color:rgba(26,122,60,0.2);">
                                    <div style="display:flex;align-items:center;gap:12px;">
                                        <div style="width:40px;height:40px;background:rgba(26,122,60,0.2);border:1px solid rgba(26,122,60,0.3);
                                                    border-radius:10px;display:flex;align-items:center;justify-content:center;color:#23a352;font-size:1.1rem;">
                                            <i class="bi bi-collection-play-fill"></i>
                                        </div>
                                        <div>
                                            <div style="font-weight:700;font-size:1rem;color:#f0f0eb;">{{ $alineacion->nombre }}</div>
                                            @if($alineacion->descripcion)
                                                <div style="font-size:0.75rem;color:#606060;">{{ $alineacion->descripcion }}</div>
                                            @endif
                                        </div>
                                    </div>
                                    <button type="button" class="modal-close-btn" data-bs-dismiss="modal">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </div>

                                {{-- Body --}}
                                <div class="modal-body" style="background:#161616;padding:1.5rem;">
                                    @php
                                        $posiciones = $alineacion->posiciones;
                                        if (is_string($posiciones))
                                            $posiciones = json_decode($posiciones, true);
                                    @endphp

                                    <div style="display:flex;justify-content:center;">
                                        <div class="cancha-wrapper-modal">
                                            <div class="cancha-modal">
                                                <div class="lm-modal"></div>
                                                <div class="cc-modal"></div>
                                                <div class="area-modal area-sup-modal"></div>
                                                <div class="area-modal area-inf-modal"></div>

                                                @for($i = 1; $i <= 11; $i++)
                                                    @php
                                                        $pos = collect($posiciones ?? [])->firstWhere('id', 'jugador' . $i);
                                                    @endphp
                                                    @if($pos)
                                                        <div class="ficha-modal"
                                                             style="left:{{ $pos['x'] ?? 0 }}px; top:{{ $pos['y'] ?? 0 }}px;">
                                                            <span>{{ $i }}</span>
                                                        </div>
                                                    @endif
                                                @endfor
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Footer --}}
                                <div class="modal-footer-custom">
                                    <button class="btn-modal-sec" data-bs-dismiss="modal">Cerrar</button>
                                    <a href="{{ route('alineaciones.edit', $alineacion->id) }}" class="btn-modal-pri">
                                        <i class="bi bi-pencil-square"></i> Editar
                                    </a>
                                </div>

                            </div>
                        </div>
                    </div>

                    @endforeach
                </tbody>
            </table>
        </div>

    </div>

    @push('styles')
    <style>
        .btn-nuevo {
            background:#1a7a3c;color:#fff;border:none;border-radius:8px;
            padding:0.5rem 1.1rem;font-size:0.875rem;font-weight:500;
            font-family:'DM Sans',sans-serif;cursor:pointer;
            display:inline-flex;align-items:center;gap:7px;
            transition:background 0.15s,transform 0.1s;text-decoration:none;
        }
        .btn-nuevo:hover{background:#23a352;transform:translateY(-1px);color:#fff;}

        .tabla-card{background:#111;border:1px solid rgba(255,255,255,0.06);border-radius:14px;overflow:hidden;}
        .tabla-moderna{width:100%;border-collapse:collapse;}
        .tabla-moderna thead th{background:#0d0d0d;color:#606060;font-size:0.72rem;font-weight:600;
            letter-spacing:0.08em;text-transform:uppercase;padding:0.85rem 1.25rem;
            border-bottom:1px solid rgba(255,255,255,0.05);}
        .tabla-moderna tbody td{padding:0.9rem 1.25rem;border-bottom:1px solid rgba(255,255,255,0.04);
            font-size:0.875rem;color:#a0a09a;vertical-align:middle;}
        .tabla-moderna tbody tr:last-child td{border-bottom:none;}
        .tabla-moderna tbody tr:hover td{background:rgba(255,255,255,0.02);}

        .accion-btn{width:32px;height:32px;border-radius:8px;border:1px solid rgba(255,255,255,0.08);
            background:transparent;display:inline-flex;align-items:center;justify-content:center;
            font-size:0.8rem;cursor:pointer;transition:background 0.15s,border-color 0.15s,color 0.15s;
            color:#606060;text-decoration:none;}
        .accion-btn.info:hover   {background:rgba(37,99,235,0.15);border-color:rgba(37,99,235,0.3);color:#60a5fa;}
        .accion-btn.warning:hover{background:rgba(234,179,8,0.15);border-color:rgba(234,179,8,0.3);color:#fde047;}
        .accion-btn.danger:hover {background:rgba(220,38,38,0.15);border-color:rgba(220,38,38,0.3);color:#f87171;}

        .modal-dark{background:#161616!important;border:1px solid rgba(255,255,255,0.08)!important;border-radius:16px!important;color:#f0f0eb!important;}
        .modal-header-custom{display:flex;align-items:center;justify-content:space-between;padding:1.25rem 1.5rem;border-bottom:1px solid rgba(255,255,255,0.06);}
        .modal-footer-custom{padding:1rem 1.5rem;border-top:1px solid rgba(255,255,255,0.06);display:flex;justify-content:flex-end;gap:8px;background:#161616;border-radius:0 0 16px 16px;}
        .modal-close-btn{background:transparent;border:1px solid rgba(255,255,255,0.1);color:#606060;border-radius:8px;
            width:32px;height:32px;display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:0.8rem;}
        .modal-close-btn:hover{color:#f87171;border-color:rgba(220,38,38,0.3);}
        .btn-modal-sec{background:transparent;border:1px solid rgba(255,255,255,0.1);color:#a0a09a;border-radius:8px;
            padding:0.5rem 1rem;font-size:0.875rem;font-family:'DM Sans',sans-serif;cursor:pointer;}
        .btn-modal-sec:hover{background:rgba(255,255,255,0.06);color:#f0f0eb;}
        .btn-modal-pri{background:#1a7a3c;border:none;color:#fff;border-radius:8px;padding:0.5rem 1.25rem;
            font-size:0.875rem;font-family:'DM Sans',sans-serif;font-weight:500;cursor:pointer;
            display:inline-flex;align-items:center;gap:6px;transition:background 0.15s;text-decoration:none;}
        .btn-modal-pri:hover{background:#23a352;color:#fff;}

        /* Cancha modal */
        .cancha-wrapper-modal{
            padding:10px;border-radius:14px;
            background:linear-gradient(135deg,#14532d,#166534);
            box-shadow:0 10px 30px rgba(0,0,0,0.5);
            display:inline-block;
        }
        .cancha-modal{
            position:relative;width:480px;height:640px;
            background:repeating-linear-gradient(to bottom,#3f9c48 0px,#3f9c48 40px,#34853d 40px,#34853d 80px);
            border:3px solid #fff;border-radius:12px;overflow:hidden;
        }
        .lm-modal{position:absolute;top:50%;left:0;width:100%;height:2px;background:#fff;transform:translateY(-50%);}
        .cc-modal{position:absolute;width:80px;height:80px;border:2px solid #fff;border-radius:50%;
            top:50%;left:50%;transform:translate(-50%,-50%);}
        .area-modal{position:absolute;width:130px;height:90px;border:2px solid #fff;
            left:50%;transform:translateX(-50%);border-radius:14px;}
        .area-sup-modal{top:0;border-bottom:none;}
        .area-inf-modal{bottom:0;border-top:none;}
        .ficha-modal{
            position:absolute;
            width:40px;height:40px;border-radius:50%;
            background:radial-gradient(circle at 30% 30%,#38bdf8,#1d4ed8);
            border:2px solid #fff;
            display:flex;align-items:center;justify-content:center;
            font-size:0.7rem;font-weight:700;color:#fff;
            box-shadow:0 3px 8px rgba(0,0,0,0.4);
            transform:translate(-50%,-50%);
            transition:transform 0.15s;
        }
        .ficha-modal:hover{transform:translate(-50%,-50%) scale(1.15);}

        /* SweetAlert */
        .swal2-popup{background:#161616!important;color:#f0f0eb!important;border:1px solid rgba(255,255,255,0.08)!important;border-radius:16px!important;}
        .swal2-title{color:#f0f0eb!important;}
        .swal2-html-container{color:#a0a09a!important;}
        .swal2-confirm{background:#dc2626!important;border-radius:8px!important;}
        .swal2-cancel{background:#2e2e2e!important;border-radius:8px!important;color:#a0a09a!important;}
    </style>
    @endpush

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.querySelectorAll('.delete-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const form = this.closest('form');
                Swal.fire({
                    title: '¿Eliminar alineación?',
                    text: 'Esta acción no se puede deshacer.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar',
                    background: '#161616', color: '#f0f0eb',
                    confirmButtonColor: '#dc2626', cancelButtonColor: '#2e2e2e',
                }).then(r => { if (r.isConfirmed) form.submit(); });
            });
        });
    </script>
    @endpush

</x-app-layout>