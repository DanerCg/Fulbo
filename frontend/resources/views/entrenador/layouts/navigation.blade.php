{{-- <nav class="fixed w-full bg-white shadow-md z-50 border-b border-olive-100">    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Logo -->
            <div class="flex items-center">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('entrenador.dashboard') }}" class="flex items-center space-x-3">
                        <div class="w-12 h-12 rounded-full overflow-hidden flex-shrink-0 flex items-center justify-center border border-gray-200">
                            <img src="{{ asset('images/Logo_fulbo.png') }}" 
                                alt="Logo FULBO" 
                                style="max-width: 48px; max-height: 48px; width: auto; height: auto; object-fit: contain;">
                        </div>
                        <div>
                            <span class="text-sm font-medium text-olive-primary block">FULBO</span>
                            <span class="text-xs text-gray-500">Entrenador</span>
                        </div>
                    </a>
                </div>

                <!-- Desktop Navigation - SIN CONDICIONES -->
                <div class="md:ml-8 flex space-x-1">
                    <!-- ¡¡¡PLANTILLA - SIEMPRE VISIBLE!!! -->
                    <a href="/entrenador/plantilla" 
                       class="text-gray-700 hover:bg-olive-50 hover:text-olive-primary px-4 py-2 rounded-lg font-medium transition-colors duration-200 flex items-center">
                        <i class="fas fa-list-ol mr-2"></i>
                        Plantilla
                    </a>
                </div>
            </div>

            <!-- User Menu -->
            <div class="flex items-center space-x-4">
                <div class="relative">
                    <button id="user-menu-button" class="flex items-center space-x-2 focus:outline-none">
                        <div class="w-9 h-9 rounded-full bg-olive-gradient flex items-center justify-center text-white font-semibold">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <div class="hidden md:block text-left">
                            <p class="text-sm font-medium text-gray-900">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-gray-500">Entrenador</p>
                        </div>
                    </button>
                </div>
            </div>
        </div>
    </div>
</nav>

<script>
    // Script mínimo
</script> --}}