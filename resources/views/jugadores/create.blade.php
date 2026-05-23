<x-app-layout>
    <x-slot name="header">
        <h2 class="fw-bold text-dark">
            <i class="bi bi-person-plus-fill"></i> Nuevo Jugador
        </h2>
    </x-slot>

    <div class="container py-4">
        <div class="card shadow border-0">
            <div class="card-body">
                <!-- Modal Crear Jugador -->
<form action="{{ route('jugadores.store') }}" method="POST">
    @csrf
    <div class="modal-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nombre</label>
                <input type="text" name="nombre" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Apellido</label>
                <input type="text" name="apellido" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Tipo</label>
                <select name="tipo_jugador_id" class="form-select" required>
                    <option value="">-- Selecciona un tipo --</option>
                    @foreach($tipos as $tipo)
                        <option value="{{ $tipo->id }}">{{ $tipo->nombre }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">Habilidades (JSON opcional)</label>
                <input type="text" name="habilidades" class="form-control" placeholder='{"pase":8,"tiro":9}'>
            </div>
        </div>
    </div>
    ...
</form>

            </div>
        </div>
    </div>

    <!-- Script dinámico para sliders -->
    <script>
        document.querySelectorAll('.habilidad-slider').forEach(slider => {
            slider.addEventListener('input', function() {
                const targetId = this.dataset.target;
                document.getElementById(targetId).textContent = this.value;
                const value = parseInt(this.value);
                const badge = document.getElementById(targetId);

                // Cambia el color del número según el nivel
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
