<x-app-layout>
    <x-slot name="header">
        <h2 class="fw-bold text-dark">
            <i class="bi bi-eye-fill"></i> Detalles del Equipo
        </h2>
    </x-slot>

    <div class="container py-4">
        <div class="card shadow-lg border-0">
            <div class="card-body text-center">

                <!-- 🛡️ Logo del equipo -->
                @if($equipo->logo)
                    <div class="logo-container mb-3 mx-auto">
                        <img src="{{ asset('storage/' . $equipo->logo) }}" 
                             alt="Logo del equipo" 
                             class="logo-img">
                    </div>
                @else
                    <div class="bg-secondary text-white d-inline-block rounded-circle p-5 mb-3">
                        <i class="bi bi-shield-fill" style="font-size: 3rem;"></i>
                    </div>
                @endif

                <!-- 🏟️ Información del equipo -->
                <h3 class="fw-bold text-dark mb-3">{{ $equipo->nombre }}</h3>

                <p><strong>Ciudad:</strong> {{ $equipo->ciudad ?? 'Sin especificar' }}</p>
                <p><strong>Entrenador:</strong> {{ $equipo->entrenador ?? 'Sin asignar' }}</p>
                <p><strong>Creado el:</strong> {{ $equipo->created_at->format('d/m/Y') }}</p>

                <hr>

                <!-- 🎛️ Botones -->
                <div class="d-flex justify-content-center gap-3 mt-3">
                    <a href="{{ route('equipos.edit', $equipo->id) }}" class="btn btn-warning">
                        <i class="bi bi-pencil"></i> Editar
                    </a>
                    <a href="{{ route('equipos.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left-circle"></i> Volver
                    </a>
                </div>

            </div>
        </div>
    </div>

    <!-- 🎨 Estilos -->
    <style>
        .card {
            background-color: #f8fafc;
            border-radius: 12px;
        }

        .logo-container {
            width: 180px;
            height: 180px;
            border-radius: 50%;
            overflow: hidden;
            background: #fff;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo-img {
            width: 100%;
            height: 100%;
            object-fit: contain; /* ✅ Muestra el logo completo sin cortarlo */
            object-position: center;
            border-radius: 50%;
        }
    </style>
</x-app-layout>
