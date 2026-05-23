<x-app-layout>
    <x-slot name="header">
        <h2 class="fw-bold fs-4">Nuevo Usuario</h2>
    </x-slot>

    <div class="container py-4">
        <form action="{{ route('user.store') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label for="name" class="form-label">Nombre</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}">
            </div>
            
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}">
            </div>
            
            <div class="mb-3">
                <label for="password" class="form-label">Contraseña</label>
                <input type="password" class="form-control" id="password" name="password">
            </div>
            
            <div class="mb-3">
                <label for="role_id" class="form-label">Tipo de Usuario</label>
                <select class="form-select" id="role_id" name="role_id">
                    <option value="">Selecciona un rol</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>
                            {{ $role->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- NUEVO: Campo para asignar equipo (solo visible para entrenador) -->
            <div class="mb-3" id="equipo-container" style="display: none;">
                <label for="equipo_id" class="form-label">Asignar Equipo</label>
                <select class="form-select" id="equipo_id" name="equipo_id">
                    <option value="">Selecciona un equipo</option>
                    @foreach($equipos as $equipo)
                        <option value="{{ $equipo->id }}" {{ old('equipo_id') == $equipo->id ? 'selected' : '' }}>
                            {{ $equipo->nombre }} 
                            @if($equipo->user_id)
                                (Ya tiene entrenador)
                            @endif
                        </option>
                    @endforeach
                </select>
                <small class="text-muted">Solo para usuarios con rol de entrenador</small>
            </div>

            <button type="submit" class="btn btn-success">Guardar</button>
            <a href="{{ route('user.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>

    <!-- JavaScript para mostrar/ocultar campo de equipo -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const roleSelect = document.getElementById('role_id');
            const equipoContainer = document.getElementById('equipo-container');
            
            function toggleEquipoField() {
                // Mostrar solo si el rol seleccionado es "entrenador" (id=2)
                equipoContainer.style.display = roleSelect.value === '2' ? 'block' : 'none';
                
                // Si no es entrenador, limpiar el valor
                if (roleSelect.value !== '2') {
                    document.getElementById('equipo_id').value = '';
                }
            }
            
            // Ejecutar al cargar
            toggleEquipoField();
            
            // Ejecutar al cambiar rol
            roleSelect.addEventListener('change', toggleEquipoField);
        });
    </script>
</x-app-layout>