<x-app-layout>
    <x-slot name="header">
        <h2 class="fw-bold text-dark">
            <i class="bi bi-person-badge-fill"></i> Detalles del Jugador
        </h2>
    </x-slot>

    <div class="container py-4">
        <div class="card card-custom shadow border-0">
            <div class="card-body">
                <!-- Información del jugador -->
                <h3 class="fw-bold text-dark mb-3">
                    {{ $jugador->nombre }} {{ $jugador->apellido }}
                </h3>

                <p><strong>Posición:</strong> {{ $jugador->tipo->nombre ?? 'Sin tipo asignado' }}</p>

                <div class="mt-3">
                    <a href="{{ route('jugadores.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Volver al listado
                    </a>
                </div>

                <hr class="my-4">

                <!-- Estadísticas del jugador -->
                <h4 class="fw-bold text-dark mb-3">
                    <i class="bi bi-graph-up"></i> Promedios de Estadísticas Reales
                </h4>

                @if($estadisticasPromedio->isEmpty())
                    <div class="alert alert-warning text-center" role="alert">
                        Este jugador aún no tiene estadísticas registradas en partidos.
                    </div>
                @else
                    <table class="table table-bordered align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>Tipo de Estadística</th>
                                <th>Promedio</th>
                                <th>Partidos</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($estadisticasPromedio as $est)
                                @php
                                    // Colores y estilos según tipo de estadística
                                    $color = $est->unidad === '%'
                                        ? ($est->promedio >= 80 ? 'bg-success text-white'
                                            : ($est->promedio >= 50 ? 'bg-warning text-dark' : 'bg-danger text-white'))
                                        : 'bg-info text-dark';
                                @endphp
                                <tr>
                                    <td>{{ $est->tipo_nombre }}</td>
                                    <td>
                                        @if($est->unidad === '%')
                                            <span class="badge {{ $color }}">
                                                {{ number_format($est->promedio, 2) }}%
                                            </span>

                                            <!-- Barra visual -->
                                            <div class="progress mt-2" style="height: 8px;">
                                                <div class="progress-bar {{ $color }}" role="progressbar"
                                                    style="width: {{ $est->promedio }}%;"
                                                    aria-valuenow="{{ $est->promedio }}" aria-valuemin="0"
                                                    aria-valuemax="100"></div>
                                            </div>
                                        @else
                                            <span class="badge {{ $color }}">
                                                {{ number_format($est->promedio, 2) }} por partido
                                            </span>
                                        @endif
                                    </td>
                                    <td>{{ $est->partidos }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>
    

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</x-app-layout>
