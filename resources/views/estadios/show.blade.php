<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Estadio: {{ $estadio->nombre }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('estadios.edit', $estadio) }}" 
                   class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                    <i class="fas fa-edit mr-2"></i> Editar
                </a>
                <a href="{{ route('estadios.index') }}" 
                   class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    <i class="fas fa-arrow-left mr-2"></i> Volver
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        <!-- Imagen y información básica -->
                        <div class="lg:col-span-2">
                            @if($estadio->imagen)
                                <img src="{{ Storage::url($estadio->imagen) }}" 
                                     alt="{{ $estadio->nombre }}"
                                     class="w-full h-64 md:h-96 object-cover rounded-lg shadow-lg">
                            @else
                                <div class="w-full h-64 md:h-96 bg-gray-200 dark:bg-gray-700 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-stadium text-8xl text-gray-400"></i>
                                </div>
                            @endif
                            
                            <div class="mt-6">
                                <h3 class="text-2xl font-bold mb-4">Información del Estadio</h3>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                                        <h4 class="font-semibold text-gray-500 dark:text-gray-400 mb-2">
                                            <i class="fas fa-info-circle mr-2"></i> Nombre
                                        </h4>
                                        <p class="text-lg">{{ $estadio->nombre }}</p>
                                    </div>
                                    
                                    <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                                        <h4 class="font-semibold text-gray-500 dark:text-gray-400 mb-2">
                                            <i class="fas fa-map-marker-alt mr-2"></i> Ubicación
                                        </h4>
                                        <p class="text-lg">{{ $estadio->ciudad }}, {{ $estadio->pais }}</p>
                                    </div>
                                    
                                    @if($estadio->equipo)
                                        <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                                            <h4 class="font-semibold text-gray-500 dark:text-gray-400 mb-2">
                                                <i class="fas fa-users mr-2"></i> Equipo Local
                                            </h4>
                                            <p class="text-lg">
                                                <span class="bg-blue-100 text-blue-800 text-sm font-medium px-3 py-1 rounded-full">
                                                    {{ $estadio->equipo->nombre }}
                                                </span>
                                            </p>
                                        </div>
                                    @endif
                                    
                                    <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                                        <h4 class="font-semibold text-gray-500 dark:text-gray-400 mb-2">
                                            <i class="fas fa-calendar-alt mr-2"></i> Registrado
                                        </h4>
                                        <p class="text-lg">{{ $estadio->created_at->format('d/m/Y H:i') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Acciones y detalles adicionales -->
                        <div class="space-y-6">
                            <!-- Acciones rápidas -->
                            <div class="bg-gray-50 dark:bg-gray-700 p-6 rounded-lg">
                                <h4 class="font-semibold text-lg mb-4">Acciones</h4>
                                
                                <div class="space-y-3">
                                    <a href="{{ route('estadios.edit', $estadio) }}" 
                                       class="flex items-center justify-center w-full bg-yellow-500 hover:bg-yellow-600 text-white font-medium py-2 px-4 rounded">
                                        <i class="fas fa-edit mr-2"></i> Editar Estadio
                                    </a>
                                    
                                    <form action="{{ route('estadios.destroy', $estadio) }}" method="POST" class="w-full">
                                        @csrf @method('DELETE')
                                        <button type="submit" 
                                                onclick="return confirm('¿Estás seguro de eliminar este estadio? Esta acción no se puede deshacer.')"
                                                class="flex items-center justify-center w-full bg-red-500 hover:bg-red-600 text-white font-medium py-2 px-4 rounded">
                                            <i class="fas fa-trash mr-2"></i> Eliminar Estadio
                                        </button>
                                    </form>
                                    
                                    <a href="{{ route('estadios.index') }}" 
                                       class="flex items-center justify-center w-full bg-gray-500 hover:bg-gray-600 text-white font-medium py-2 px-4 rounded">
                                        <i class="fas fa-list mr-2"></i> Ver Todos los Estadios
                                    </a>
                                </div>
                            </div>
                            
                            <!-- Información del equipo (si tiene) -->
                            @if($estadio->equipo)
                                <div class="bg-gray-50 dark:bg-gray-700 p-6 rounded-lg">
                                    <h4 class="font-semibold text-lg mb-4">Equipo Asociado</h4>
                                    
                                    <div class="flex items-center space-x-4">
                                        @if($estadio->equipo->logo)
                                            <img src="{{ Storage::url($estadio->equipo->logo) }}" 
                                                 alt="{{ $estadio->equipo->nombre }}"
                                                 class="w-16 h-16 object-cover rounded-full">
                                        @else
                                            <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center">
                                                <i class="fas fa-users text-blue-500 text-xl"></i>
                                            </div>
                                        @endif
                                        
                                        <div>
                                            <h5 class="font-bold">{{ $estadio->equipo->nombre }}</h5>
                                            @if($estadio->equipo->ciudad)
                                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                                    <i class="fas fa-map-marker-alt mr-1"></i>
                                                    {{ $estadio->equipo->ciudad }}
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                    
                                    <div class="mt-4">
                                        <a href="{{ route('equipos.show', $estadio->equipo) }}" 
                                           class="text-blue-500 hover:text-blue-700 font-medium">
                                            <i class="fas fa-external-link-alt mr-2"></i> Ver equipo completo
                                        </a>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>