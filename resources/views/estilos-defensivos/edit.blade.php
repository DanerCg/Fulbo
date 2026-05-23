<x-app-layout>
    <div class="container py-4">

        <h2 class="fw-bold text-dark mb-4">✏ Editar Estilo Defensivo</h2>

        <form action="{{ route('estilos-defensivos.update', $estilos_defensivo) }}"
              method="POST">
            @csrf
            @method('PUT')

            <!-- Nombre -->
            <div class="mb-3">
                <label class="form-label fw-bold">Nombre del estilo defensivo</label>
                <input type="text"
                       name="nombre"
                       class="form-control"
                       value="{{ old('nombre', $estilos_defensivo->nombre) }}"
                       required>
            </div>

            <!-- Descripción -->
            <div class="mb-3">
                <label class="form-label fw-bold">Descripción</label>
                <textarea name="descripcion"
                          class="form-control"
                          rows="4">{{ old('descripcion', $estilos_defensivo->descripcion) }}</textarea>
            </div>

            <button type="submit" class="btn btn-dark w-100 mt-3">
                💾 Guardar cambios
            </button>

        </form>

    </div>
</x-app-layout>
