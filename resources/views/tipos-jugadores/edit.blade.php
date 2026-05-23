<x-app-layout>
    <x-slot name="header">
        <h2 class="fw-bold text-dark">
            <i class="bi bi-pencil"></i> Editar Tipo de Jugador
        </h2>
    </x-slot>

    <div class="container py-4">
        <div class="card card-custom shadow border-0">
            <div class="card-body">
                <form action="{{ route('tipos-jugadores.update', $tipo->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Nombre del Tipo de Jugador</label>
                        <input type="text" name="nombre" class="form-control" value="{{ $tipo->nombre }}" required>
                    </div>

                    <button type="submit" class="btn btn-dark">
                        <i class="bi bi-check-lg me-1"></i> Actualizar
                    </button>
                    <a href="{{ route('tipos-jugadores.index') }}" class="btn btn-secondary ms-2">
                        <i class="bi bi-arrow-left me-1"></i> Volver
                    </a>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
