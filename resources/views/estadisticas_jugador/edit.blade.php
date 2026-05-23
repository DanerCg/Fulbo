<x-app-layout>
    <x-slot name="header">
        <h2 class="fw-bold text-dark">
            <i class="bi bi-pencil-square"></i> Editar Estadística de Jugador
        </h2>
    </x-slot>

    <div class="container py-4">
        <!-- 🔙 Volver -->
        <a href="{{ route('estadisticas-jugador.index') }}" class="btn btn-secondary mb-3">
            <i class="bi bi-arrow-left-circle"></i> Volver al listado
        </a>

        <div class="card card-custom shadow border-0">
            <div class="card-body">

                <form action="{{ route('estadisticas-jugador.update', $estadistica->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- 🧍 Jugador -->
                    <div class="mb-3">
                        <label for="jugador_id" class="form-label fw-semibold">
                            <i class="bi bi-person-badge"></i> Jugador
                        </label>
                        <select name="jugador_id" id="jugador_id" class="form-select" required>
                            <option value="">-- Selecciona un jugador --</option>
                            @foreach($jugadores as $jugador)
                                <option value="{{ $jugador->id }}" {{ $jugador->id == $estadistica->jugador_id ? 'selected' : '' }}>
                                    {{ $jugador->nombre }} {{ $jugador->apellido }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- 📊 Tipo de Estadística -->
                    <div class="mb-3">
                        <label for="tipo_estadistica_id" class="form-label fw-semibold">
                            <i class="bi bi-clipboard-data"></i> Tipo de Estadística
                        </label>
                        <select name="tipo_estadistica_id" id="tipo_estadistica_id" class="form-select" required>
                            <option value="">-- Selecciona un tipo --</option>
                            @foreach($tiposEstadisticas as $tipo)
                                <option value="{{ $tipo->id }}" {{ $tipo->id == $estadistica->tipo_estadistica_id ? 'selected' : '' }}>
                                    {{ $tipo->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- 🔢 Valor -->
                    <div class="mb-4">
                        <label for="valor" class="form-label fw-semibold">
                            <i class="bi bi-123"></i> Valor
                        </label>
                        <input type="text" name="valor" id="valor" class="form-control"
                            value="{{ old('valor', $estadistica->valor) }}" placeholder="Ejemplo: 5, 80%, 8/10" required>
                    </div>

                    <!-- 🧭 Botones -->
                    <div class="d-flex justify-content-end gap-2">
                        <button type="reset" class="btn btn-outline-dark">
                            <i class="bi bi-arrow-counterclockwise"></i> Restablecer
                        </button>
                        <button type="submit" class="btn btn-dark">
                            <i class="bi bi-save"></i> Guardar Cambios
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <!-- 💅 Estilo para mantener coherencia -->
    @push('styles')
    <style>
        .card-custom {
            background-color: #ffffff;
        }

        .form-label {
            color: #000000;
        }

        .form-control, .form-select {
            border-color: #000000;
        }

        .form-control:focus, .form-select:focus {
            border-color: #000000;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.3);
        }

        .btn-dark {
            background-color: #000000;
            color: #fff;
        }

        .btn-dark:hover {
            background-color: #333333;
        }

        .btn-outline-dark:hover {
            background-color: #000000;
            color: #fff;
        }
    </style>
    @endpush
</x-app-layout>
