<x-app-layout>
    <x-slot name="header">
        <h2 class="fw-bold text-dark">
            <i class="bi bi-pencil-square"></i> Editar Jugador
        </h2>
    </x-slot>

    <div class="container py-4">
        <div class="card shadow border-0">
            <div class="card-body">
                <form action="{{ route('jugadores.update', $jugador->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Nombre -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nombre</label>
                        <input type="text" name="nombre" class="form-control" value="{{ $jugador->nombre }}" required>
                    </div>

                    <!-- Apellido -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Apellido</label>
                        <input type="text" name="apellido" class="form-control" value="{{ $jugador->apellido }}" required>
                    </div>

                    <!-- Tipo -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Tipo de Jugador</label>
                        <select name="tipo_jugador_id" class="form-select" required>
                            @foreach($tipos as $tipo)
                                <option value="{{ $tipo->id }}" {{ $jugador->tipo_jugador_id == $tipo->id ? 'selected' : '' }}>
                                    {{ $tipo->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <hr>
                    <h5 class="fw-bold mb-3 text-dark">Habilidades</h5>

                    @php
                        $habilidades = ['pase', 'remate', 'regate', 'defensa', 'velocidad', 'resistencia', 'mentalidad'];
                        $jugadorHabilidades = $jugador->habilidades ?? [];
                    @endphp

                    <div class="row">
                        @foreach($habilidades as $habilidad)
                            @php
                                $valor = $jugadorHabilidades[$habilidad] ?? 5;
                                $color = $valor <= 3 ? 'bg-danger' : ($valor <= 7 ? 'bg-warning text-dark' : 'bg-success');
                            @endphp

                            <div class="col-md-6 mb-4">
                                <label class="form-label text-capitalize fw-semibold d-flex justify-content-between">
                                    <span>{{ ucfirst($habilidad) }}</span>
                                    <span id="valor_{{ $habilidad }}" class="badge {{ $color }} fs-6">{{ $valor }}</span>
                                </label>

                                <input type="range"
                                       name="habilidades[{{ $habilidad }}]"
                                       class="form-range habilidad-slider"
                                       min="1" max="10" value="{{ $valor }}"
                                       data-target="valor_{{ $habilidad }}">
                            </div>
                        @endforeach
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-dark">
                            <i class="bi bi-save"></i> Actualizar Jugador
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Script dinámico para sliders -->
    <script>
        document.querySelectorAll('.habilidad-slider').forEach(slider => {
            slider.addEventListener('input', function() {
                const targetId = this.dataset.target;
                const value = parseInt(this.value);
                const badge = document.getElementById(targetId);
                badge.textContent = value;

                if (value <= 3) {
                    badge.className = "badge bg-danger fs-6";
                } else if (value <= 7) {
                    badge.className = "badge bg-warning text-dark fs-6";
                } else {
                    badge.className = "badge bg-success fs-6";
                }
            });
        });
    </script>
</x-app-layout>
