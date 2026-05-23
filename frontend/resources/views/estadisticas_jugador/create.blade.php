<x-app-layout>
    <x-slot name="header">
        <h2 class="fw-bold text-dark">➕ Nueva Estadística de Jugador</h2>
    </x-slot>

    <div class="container py-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <form action="{{ route('estadisticas-jugador.store') }}" method="POST" id="estadisticasForm">
            @csrf
            
            <div class="mb-3">
                <label class="form-label fw-semibold">Nombre del partido</label>
                <input type="text" name="nombre_partido" class="form-control" placeholder="Ej: vs Blooming" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Tipo de competencia</label>
                <input type="text" name="competencia" class="form-control" placeholder="Ej: Torneo Clausura" required>
            </div>

            <!-- Jugador -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Jugador</label>
                <select name="jugador_id" class="form-select" required>
                    <option value="">-- Selecciona un jugador --</option>
                    @foreach($jugadores as $jugador)
                        <option value="{{ $jugador->id }}">{{ $jugador->nombre }} {{ $jugador->apellido }}</option>
                    @endforeach
                </select>
            </div>

            <hr>
            <h5 class="fw-bold mb-3">
                <i class="bi bi-graph-up"></i> Estadísticas
            </h5>

            <div id="estadisticas-container">
                <div class="row mb-3 estadistica-row">
                    <div class="col-md-4">
                        <label class="form-label">Tipo de Estadística</label>
                        <select class="form-select tipo-estadistica" name="estadisticas[0][tipo_estadistica_id]"
                            required>
                            <option value="">-- Selecciona un tipo --</option>
                            @foreach($tiposEstadisticas as $tipo)
                                <option value="{{ $tipo->id }}" data-tipo="{{ $tipo->tipo }}"
                                    data-unidad="{{ $tipo->unidad }}">
                                    {{ $tipo->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Valor</label>
                        <div class="valor-wrapper">
                            <input type="text" name="estadisticas[0][valor]" class="form-control valor-estadistica"
                                placeholder="Valor" required>
                        </div>
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <button type="button" class="btn btn-success add-estadistica w-100">➕</button>
                    </div>
                </div>
            </div>

            <button class="btn btn-primary mt-3">
                <i class="bi bi-save"></i> Guardar Estadísticas
            </button>
        </form>
    </div>

    <script>
        let contador = 1;

        document.addEventListener('click', function (e) {
            if (e.target.classList.contains('add-estadistica')) {
                const container = document.getElementById('estadisticas-container');
                const row = e.target.closest('.estadistica-row');
                const newRow = row.cloneNode(true);

                // limpiar valores
                const select = newRow.querySelector('select.tipo-estadistica');
                select.name = `estadisticas[${contador}][tipo_estadistica_id]`;
                select.value = '';

                const wrapper = newRow.querySelector('.valor-wrapper');
                wrapper.innerHTML = `<input type="text" name="estadisticas[${contador}][valor]" class="form-control valor-estadistica" placeholder="Valor" required>`;

                // cambiar botón
                const btn = newRow.querySelector('button');
                btn.classList.remove('btn-success', 'add-estadistica');
                btn.classList.add('btn-danger', 'remove-estadistica');
                btn.textContent = '❌';

                container.appendChild(newRow);
                contador++;
            }

            if (e.target.classList.contains('remove-estadistica')) {
                e.target.closest('.estadistica-row').remove();
            }
        });

        document.addEventListener('change', function (e) {
            if (!e.target.classList.contains('tipo-estadistica')) return;

            const selected = e.target.selectedOptions[0];
            const tipo = selected.dataset.tipo;
            const unidad = selected.dataset.unidad || '';
            const wrapper = e.target.closest('.estadistica-row').querySelector('.valor-wrapper');
            const inputName = wrapper.querySelector('input').name;

            let inputHTML = '';
            switch (tipo) {
                case 'simple':
                    inputHTML = `<input type="number" step="1" class="form-control" name="${inputName}" required>`;
                    break;
                case 'decimal':
                    inputHTML = `<input type="number" step="0.01" class="form-control" name="${inputName}" required>`;
                    break;
                case 'porcentaje':
                    inputHTML = `<input type="number" min="0" max="100" step="0.1" class="form-control" name="${inputName}" placeholder="% Ej: 45" required>`;
                    break;
                case 'proporcion':
                    inputHTML = `<input type="text" class="form-control" name="${inputName}" placeholder="ej. 8/10" required>`;
                    break;
                default:
                    inputHTML = `<input type="text" class="form-control" name="${inputName}" required>`;
            }

            wrapper.innerHTML = `
                <div class="input-group">
                    ${inputHTML}
                    ${unidad ? `<span class="input-group-text">${unidad}</span>` : ''}
                </div>
            `;
        });
    </script>
</x-app-layout>