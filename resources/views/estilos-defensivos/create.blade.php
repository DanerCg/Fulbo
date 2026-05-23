<x-app-layout>
    <div class="container py-4">
        <h2 class="fw-bold mb-3">➕ Crear Estilo Defensivo</h2>

        <form action="{{ route('estilos-defensivos.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-bold">Nombre del estilo</label>
                <input type="text" name="nombre" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Descripción</label>
                <textarea name="descripcion" class="form-control" rows="3"></textarea>
            </div>

            <button type="submit" class="btn btn-dark">💾 Guardar</button>
            <a href="{{ route('estilos-defensivos.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</x-app-layout>
