<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Crear Nuevo Estadio
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form action="{{ route('estadios.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Columna izquierda -->
                            <div class="space-y-6">
                                <!-- Nombre -->
                                <div>
                                    <x-input-label for="nombre" value="Nombre *" />
                                    <x-text-input id="nombre" name="nombre" type="text" class="mt-1 block w-full" 
                                                  :value="old('nombre')" required autofocus />
                                    <x-input-error :messages="$errors->get('nombre')" class="mt-2" />
                                </div>
                                
                                <!-- Ciudad -->
                                <div>
                                    <x-input-label for="ciudad" value="Ciudad *" />
                                    <x-text-input id="ciudad" name="ciudad" type="text" class="mt-1 block w-full" 
                                                  :value="old('ciudad')" required />
                                    <x-input-error :messages="$errors->get('ciudad')" class="mt-2" />
                                </div>
                                
                                <!-- País -->
                                <div>
                                    <x-input-label for="pais" value="País *" />
                                    <x-text-input id="pais" name="pais" type="text" class="mt-1 block w-full" 
                                                  :value="old('pais')" required />
                                    <x-input-error :messages="$errors->get('pais')" class="mt-2" />
                                </div>
                            </div>
                            
                            <!-- Columna derecha -->
                            <div class="space-y-6">
                                <!-- Equipo -->
                                <div>
                                    <x-input-label for="equipo_id" value="Equipo (opcional)" />
                                    <select id="equipo_id" name="equipo_id" 
                                            class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                        <option value="">Seleccionar equipo...</option>
                                        @foreach($equipos as $equipo)
                                            <option value="{{ $equipo->id }}" {{ old('equipo_id') == $equipo->id ? 'selected' : '' }}>
                                                {{ $equipo->nombre }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('equipo_id')" class="mt-2" />
                                </div>
                                
                                <!-- Imagen -->
                                <div>
                                    <x-input-label for="imagen" value="Imagen (opcional)" />
                                    <input id="imagen" name="imagen" type="file" 
                                           accept="image/*"
                                           class="mt-1 block w-full text-gray-500 dark:text-gray-400
                                                  file:mr-4 file:py-2 file:px-4
                                                  file:rounded-full file:border-0
                                                  file:text-sm file:font-semibold
                                                  file:bg-blue-50 file:text-blue-700
                                                  hover:file:bg-blue-100
                                                  dark:file:bg-blue-900 dark:file:text-blue-300">
                                    <x-input-error :messages="$errors->get('imagen')" class="mt-2" />
                                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                        Formatos: JPG, PNG, GIF (Máx: 2MB)
                                    </p>
                                </div>
                                
                                <!-- Vista previa de imagen -->
                                <div id="image-preview" class="hidden mt-4">
                                    <x-input-label value="Vista previa" />
                                    <img id="preview" class="mt-2 w-48 h-32 object-cover rounded">
                                </div>
                            </div>
                        </div>
                        
                        <!-- Botones -->
                        <div class="flex items-center justify-end mt-8 space-x-4">
                            <a href="{{ route('estadios.index') }}" 
                               class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                <i class="fas fa-times mr-2"></i> Cancelar
                            </a>
                            <button type="submit" 
                                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                <i class="fas fa-save mr-2"></i> Guardar Estadio
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        // Vista previa de imagen
        document.getElementById('imagen').addEventListener('change', function(e) {
            const preview = document.getElementById('preview');
            const previewContainer = document.getElementById('image-preview');
            
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    previewContainer.classList.remove('hidden');
                }
                
                reader.readAsDataURL(this.files[0]);
            } else {
                previewContainer.classList.add('hidden');
            }
        });
    </script>
    @endpush
</x-app-layout>