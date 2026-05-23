<x-app-layout>
    <x-slot name="header">
        <h2 class="fw-bold text-dark">⚽ Ver Alineación</h2>
    </x-slot>

    <div class="container py-4">
        <div class="card shadow border-0">
            <div class="card-body">

                <!-- Nombre -->
                <h3 class="mb-3">{{ $alineacion->nombre }}</h3>

                <!-- Descripción -->
                <p class="mb-4">{{ $alineacion->descripcion }}</p>

                <!-- Cancha -->
                <div class="cancha-container">
                    <div class="cancha" id="cancha">
                        <div class="circulo-central"></div>
                        <div class="linea-media"></div>
                        <div class="area-arquero-top"></div>
                        <div class="area-arquero-bottom"></div>

                        @php
                            $posiciones = $alineacion->posiciones;
                            if (is_string($posiciones)) {
                                $posiciones = json_decode($posiciones, true);
                            }
                        @endphp

                        @for ($i = 1; $i <= 11; $i++)
                            @php
                                $pos = collect($posiciones ?? [])->firstWhere('jugador', 'jugador'.$i);
                            @endphp
                            @if($pos)
                                <div class="jugador" id="jugador{{ $i }}" 
                                     style="position:absolute; left:{{ $pos['x'] }}%; top:{{ $pos['y'] }}%;">
                                </div>
                            @endif
                        @endfor
                    </div>
                </div>

            </div>
        </div>
    </div>

    <style>
        .cancha {
            position: relative;
            width: 500px;
            height: 700px;
            background: linear-gradient(to bottom, #4CAF50, #388E3C);
            border: 4px solid #fff;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
            margin: auto;
        }
        .circulo-central { position: absolute; width: 80px; height: 80px; border: 2px solid #fff; border-radius: 50%; top:50%; left:50%; transform: translate(-50%, -50%); }
        .linea-media { position: absolute; top:50%; left:0; width:100%; height:2px; background:#fff; }
        .area-arquero-top { position: absolute; top:0; left:50%; transform: translateX(-50%); width:120px; height:100px; border:2px solid #fff; border-radius:0 0 30px 30px; }
        .area-arquero-bottom { position: absolute; bottom:0; left:50%; transform: translateX(-50%); width:120px; height:100px; border:2px solid #fff; border-radius:30px 30px 0 0; }

        .jugador {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: #1976D2;
            margin: 5px;
            box-shadow: 0 3px 6px rgba(0,0,0,0.3);
        }
    </style>
</x-app-layout>
