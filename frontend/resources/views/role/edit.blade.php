<x-app-layout>
    <x-slot name="header">
        <h2 class="fw-bold fs-4">Editar Rol</h2>
    </x-slot>
    <div class="container py-4">
        <form action="{{ route('role.update', $role->id) }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre</label>
                <input type="text" class="form-control" id="nombre" name="nombre"
                    value="{{ old('nombre', isset($role) ? $role->nombre : '') }}" required>
            </div>

            <button type="submit" class="btn btn-success">Guardar</button>
            <a href="{{ route('role.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</x-app-layout>