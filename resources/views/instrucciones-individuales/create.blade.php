<x-app-layout>
    <div class="container py-4">

        <h2 class="fw-bold mb-3">📝 Nueva Instrucción Individual</h2>

        <form action="{{ route('instrucciones-individuales.store', $tactica->id) }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-bold">Jugador</label>
                <select name="jugador_id" class="form-select" required>
                    @foreach($jugadores as $j)
                        <option value="{{ $j->id }}">{{ $j->nombre }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Instrucción</label>
                <textarea name="instruccion" class="form-control" rows="3" required></textarea>
            </div>

            <button class="btn btn-dark">💾 Guardar instrucción</button>
            <a href="{{ route('tacticas-predefinidas.edit', $tactica->id) }}" class="btn btn-secondary">Volver</a>
        </form>
    </div>
</x-app-layout>
