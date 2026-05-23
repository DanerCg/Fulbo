<x-app-layout>
    <x-slot name="header">
        <h2 class="fw-bold text-dark">
            <i class="bi bi-pencil-square"></i> Editar Equipo
        </h2>
    </x-slot>

    <div class="container py-4">
        <div class="card shadow-lg border-0">
            <div class="card-body">
                <form action="{{ route('equipos.update', $equipo->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Nombre -->
                    <div class="mb-3">
                        <label for="nombre" class="form-label fw-bold">Nombre del equipo</label>
                        <input type="text" name="nombre" id="nombre" class="form-control" 
                               value="{{ old('nombre', $equipo->nombre) }}" required>
                    </div>

                    <!-- Ciudad -->
                    <div class="mb-3">
                        <label for="ciudad" class="form-label fw-bold">Ciudad</label>
                        <input type="text" name="ciudad" id="ciudad" class="form-control" 
                               value="{{ old('ciudad', $equipo->ciudad) }}">
                    </div>

                    <!-- Entrenador -->
                    <div class="mb-3">
                        <label for="entrenador" class="form-label fw-bold">Entrenador</label>
                        <input type="text" name="entrenador" id="entrenador" class="form-control" 
                               value="{{ old('entrenador', $equipo->entrenador) }}">
                    </div>

                    <!-- Logo actual -->
                    @if($equipo->logo)
                        <div class="mb-3 text-center">
                            <label class="form-label fw-bold">Logo actual</label>
                            <div>
                                <img src="{{ asset('storage/' . $equipo->logo) }}" 
                                     alt="Logo del equipo" 
                                     class="img-fluid rounded shadow" 
                                     style="width: 120px; height: 120px; object-fit: cover;">
                            </div>
                        </div>
                    @endif

                    <!-- Subir nuevo logo -->
                    <div class="mb-3">
                        <label for="logo" class="form-label fw-bold">Actualizar logo</label>
                        <input type="file" name="logo" id="logo" class="form-control">
                        <small class="text-muted">Deja vacío si no deseas cambiar el logo.</small>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('equipos.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left-circle"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-dark">
                            <i class="bi bi-save"></i> Guardar Cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        .card {
            background-color: #f8fafc;
            border-radius: 12px;
        }
        .btn i {
            vertical-align: middle;
            margin-right: 5px;
        }
    </style>
</x-app-layout>
