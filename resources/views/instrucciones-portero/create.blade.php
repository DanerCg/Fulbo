<x-app-layout>
    <div class="container py-4">

        <h2 class="fw-bold mb-3">🧤 Nueva Instrucción del Portero</h2>

        <form action="{{ route('instrucciones-portero.store', $tactica->id) }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-bold">Tipo de instrucción</label>
                <select name="tipo_instruccion" class="form-select" required>
                    <option value="salidas">Salidas</option>
                    <option value="juego_de_pies">Juego de pies</option>
                    <option value="distribucion">Distribución</option>
                    <option value="colocacion">Colocación</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Valor</label>
                <select name="valor" class="form-select" required>
                    <option value="agresivo">Agresivo</option>
                    <option value="normal">Normal</option>
                    <option value="pasivo">Pasivo</option>
                </select>
            </div>

            <button class="btn btn-dark">💾 Guardar</button>
            <a href="{{ route('tacticas-predefinidas.edit', $tactica->id) }}" class="btn btn-secondary">Volver</a>
        </form>

    </div>
</x-app-layout>
