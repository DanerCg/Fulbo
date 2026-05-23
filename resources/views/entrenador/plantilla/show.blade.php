<x-entrenador-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ $jugador->nombre }} {{ $jugador->apellido }}
                </h2>
                <p class="text-sm text-gray-600">{{ $jugador->equipo->nombre }}</p>
            </div>
            <a href="{{ route('entrenador.plantilla.index') }}"
               class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition">
                Volver a la plantilla
            </a>
        </div>
    </x-slot>

    <!-- Agrega margen superior para evitar solapamiento -->
    <div class="mt-8 py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <!-- Columna izquierda: Foto e info básica -->
                        <div class="md:col-span-1 space-y-6">
                            <!-- Foto del jugador -->
                            <div class="flex flex-col items-center">
                                @if($jugador->foto)
                                    <div class="relative w-48 h-48 rounded-full overflow-hidden border-4 border-gray-200 shadow-lg">
                                        <img src="{{ asset('storage/' . $jugador->foto) }}" 
                                             alt="{{ $jugador->nombre }} {{ $jugador->apellido }}"
                                             class="w-full h-full object-cover object-center">
                                    </div>
                                @else
                                    <div class="w-48 h-48 rounded-full bg-gradient-to-br from-gray-300 to-gray-400 flex items-center justify-center border-4 border-gray-200 shadow-lg">
                                        <div class="text-white text-4xl font-bold">
                                            {{ substr($jugador->nombre, 0, 1) }}{{ substr($jugador->apellido, 0, 1) }}
                                        </div>
                                    </div>
                                @endif
                                
                                <!-- Nombre completo debajo de la foto -->
                                <div class="mt-4 text-center">
                                    <h3 class="text-2xl font-bold text-gray-900">
                                        {{ $jugador->nombre }} {{ $jugador->apellido }}
                                    </h3>
                                    <p class="text-gray-600 mt-1">{{ $jugador->equipo->nombre }}</p>
                                </div>
                            </div>
                            
                            <!-- Información básica -->
                            <div class="bg-gray-50 rounded-lg p-6 space-y-5">
                                <div class="text-center">
                                    <span class="px-4 py-2 bg-blue-100 text-blue-800 rounded-full text-sm font-semibold">
                                        {{ $jugador->tipoJugador->nombre }}
                                    </span>
                                </div>
                                
                                <div class="space-y-4">
                                    <div class="flex items-center space-x-3">
                                        <svg class="w-5 h-5 text-gray-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM4.332 8.027a6.012 6.012 0 011.912-2.706C6.512 5.73 6.974 6 7.5 6A1.5 1.5 0 019 7.5V8a2 2 0 004 0 2 2 0 011.523-1.943A5.977 5.977 0 0116 10c0 .34-.028.675-.083 1H15a2 2 0 00-2 2v2.197A5.973 5.973 0 0110 16v-2a2 2 0 00-2-2 2 2 0 01-2-2 2 2 0 00-1.668-1.973z" clip-rule="evenodd"/>
                                        </svg>
                                        <div>
                                            <p class="text-sm font-medium text-gray-500">Nacionalidad</p>
                                            <p class="text-gray-900">{{ $jugador->nacionalidad }}</p>
                                        </div>
                                    </div>
                                    
                                    @if($jugador->seleccion)
                                        <div class="flex items-center space-x-3">
                                            <svg class="w-5 h-5 text-gray-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/>
                                                <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/>
                                            </svg>
                                            <div>
                                                <p class="text-sm font-medium text-gray-500">Selección Nacional</p>
                                                <p class="text-gray-900">{{ $jugador->seleccion->nombre }}</p>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <!-- Columna derecha: Información detallada (2/3 del ancho) -->
                        <div class="md:col-span-2">
                            <div class="bg-gray-50 rounded-lg p-6">
                                <h3 class="text-xl font-bold text-gray-900 mb-6 pb-3 border-b border-gray-200">
                                    Información del Jugador
                                </h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-entrenador-layout>