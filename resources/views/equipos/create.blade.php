<x-app-layout>
    <x-slot name="header">
        <h2 class="fw-bold text-dark">
            <i class="bi bi-shield-fill"></i> Registrar Nuevo Equipo
        </h2>
    </x-slot>

    <div class="container py-4">
        <div class="card shadow-lg border-0">
            <div class="card-body">
                <form action="{{ route('equipos.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Nombre del equipo -->
                    <div class="mb-3">
                        <label for="nombre" class="form-label fw-bold">Nombre del equipo</label>
                        <input type="text" name="nombre" id="nombre" class="form-control" placeholder="Ej: FC Barcelona" required>
                    </div>

                    <!-- Ciudad -->
                    <div class="mb-3">
                        <label for="ciudad" class="form-label fw-bold">Ciudad</label>
                        <input type="text" name="ciudad" id="ciudad" class="form-control" placeholder="Ej: Barcelona">
                    </div>

                    <!-- Entrenador -->
                    <div class="mb-3">
                        <label for="entrenador" class="form-label fw-bold">Entrenador</label>
                        <input type="text" name="entrenador" id="entrenador" class="form-control" placeholder="Ej: Hansi Flick">
                    </div>

                    <!-- Logo -->
                    <div class="mb-3">
                        <label for="logo" class="form-label fw-bold">Logo del equipo</label>
                        <input type="file" name="logo" id="logo" class="form-control">
                        <small class="text-muted">Formatos permitidos: JPG, PNG. Máx: 2 MB</small>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('equipos.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left-circle"></i> Volver
                        </a>
                        <button type="submit" class="btn btn-dark">
                            <i class="bi bi-save"></i> Guardar Equipo
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Estilos opcionales -->
    <style>
        .card {
            background-color: #f8fafc;
            border-radius: 12px;
        }
        .btn-dark i {
            vertical-align: middle;
            margin-right: 5px;
        }
        .form-label {
            color: #333;
        }
    </style>
</x-app-layout>
