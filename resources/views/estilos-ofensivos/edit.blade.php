<x-app-layout>
    <div class="container py-4">

        <h2 class="fw-bold text-dark mb-4">✏ Editar Estilo Ofensivo</h2>

        <form action="{{ route('estilos-ofensivos.update', $estilo) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-bold">Nombre</label>
                <input type="text" name="nombre" class="form-control" value="{{ $estilo->nombre }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Descripción</label>
                <textarea name="descripcion" class="form-control" rows="4">{{ $estilo->descripcion }}</textarea>
            </div>

            <button type="submit" class="btn btn-dark w-100 mt-3">
                💾 Guardar Cambios
            </button>
        </form>

    </div>
</x-app-layout>
