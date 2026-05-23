<x-app-layout>
    <x-slot name="header">
        <h2 class="fw-bold text-dark">
            ⚽ Estadísticas — {{ $partido->nombre }} ({{ $partido->competencia }})
        </h2>
    </x-slot>

    <div class="container py-4">
        <a href="{{ route('estadisticas-jugador.index') }}" class="btn btn-secondary mb-3">
            ⬅️ Volver al listado
        </a>

        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="fw-bold mb-3">Detalles del Partido</h5>
                <p>
                    <strong>Partido:</strong> {{ $partido->nombre }} <br>
                    <strong>Competencia:</strong> {{ $partido->competencia }} <br>
                    <strong>Fecha:</strong> {{ $partido->created_at->format('d/m/Y') }}
                </p>

                <hr>

                <h5 class="fw-bold mb-3">Estadísticas de Jugadores</h5>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>Jugador</th>
                                <th>Tipo de Estadística</th>
                                <th>Valor</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($partido->estadisticas as $estadistica)
                                <tr>
                                    <td>{{ $estadistica->jugador->nombre }} {{ $estadistica->jugador->apellido }}</td>
                                    <td>{{ $estadistica->tipoEstadistica->nombre }}</td>
                                    <td>{{ $estadistica->valor }}</td>
                                    <td>
                                        <a href="{{ route('estadisticas-jugador.edit', $estadistica->id) }}" 
                                           class="btn btn-sm btn-primary">✏️ Editar</a>
                                        <form action="{{ route('estadisticas-jugador.destroy', $estadistica->id) }}" 
                                              method="POST" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger"
                                                    onclick="return confirm('¿Eliminar esta estadística?')">
                                                🗑️ Eliminar
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="text-end text-muted small">
                    Total de estadísticas: {{ $partido->estadisticas->count() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
