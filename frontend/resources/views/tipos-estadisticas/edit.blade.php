<x-app-layout>
    <x-slot name="header">
        <h2 class="fw-bold text-dark">✏️ Editar Tipo de Estadística</h2>
    </x-slot>

    <div class="container py-4">
        <div class="card shadow border-0">
            <div class="card-body">
                <form action="{{ route('tipos-estadisticas.update', $tipos_estadistica->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nombre</label>
                        <input type="text" name="nombre" class="form-control" value="{{ $tipos_estadistica->nombre }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tipo</label>
                        <select name="tipo" class="form-select" required>
                            <option value="simple" @selected($tipos_estadistica->tipo == 'simple')>Simple</option>
                            <option value="porcentaje" @selected($tipos_estadistica->tipo == 'porcentaje')>Porcentaje</option>
                            <option value="proporcion" @selected($tipos_estadistica->tipo == 'proporcion')>Proporción</option>
                            <option value="decimal" @selected($tipos_estadistica->tipo == 'decimal')>Decimal</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Unidad</label>
                        <input type="text" name="unidad" class="form-control" value="{{ $tipos_estadistica->unidad }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Descripción</label>
                        <textarea name="descripcion" class="form-control">{{ $tipos_estadistica->descripcion }}</textarea>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-dark">💾 Actualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
