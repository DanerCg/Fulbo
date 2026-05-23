<x-app-layout>
    <x-slot name="header">
        <h2 class="fw-bold text-dark">
            <i class="bi bi-plus-circle"></i> Crear Tipo de Jugador
        </h2>
    </x-slot>

    <div class="container py-4">
        <div class="card shadow border-0">
            <div class="card-body">

                <form action="{{ route('tipos-jugadores.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Nombre del Tipo de Jugador</label>
                        <input type="text" name="nombre" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-dark">Crear</button>
                    <a href="{{ route('tipos-jugadores.index') }}" class="btn btn-secondary">Cancelar</a>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
