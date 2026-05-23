<x-app-layout>
    <div class="container py-4">

        <h2 class="fw-bold mb-3">🎯 Nuevo Rol de Balón Parado</h2>

        <form action="{{ route('roles-balon-parado.store', $tactica->id) }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-bold">Jugador</label>
                <select name="jugador_id" class="form-select" required>
                    <option value="">-- Selecciona jugador --</option>
                    @foreach($jugadores as $j)
                        <option value="{{ $j->id }}">{{ $j->nombre }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Tipo de rol</label>
                <select name="tipo_rol" class="form-select" required>
                    <option value="penales">Penales</option>
                    <option value="corner_izquierdo">Corner izquierdo</option>
                    <option value="corner_derecho">Corner derecho</option>
                    <option value="tiro_libre_directo">Tiro libre directo</option>
                    <option value="tiro_libre_indirecto">Tiro libre indirecto</option>
                </select>
            </div>

            <button class="btn btn-dark">💾 Guardar rol</button>
            <a href="{{ route('tacticas-predefinidas.edit', $tactica->id) }}" class="btn btn-secondary">Volver</a>
        </form>
    </div>
</x-app-layout>
