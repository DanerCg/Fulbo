<x-guest-layout>

    <style>
        /* Fondo con imagen profesional */
        body {
            background: url("{{ asset('images/fondo_login.png') }}") no-repeat center center fixed;
            background-size: cover;
            position: relative;
        }

        /* Oscurecer y suavizar fondo */
        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.35);
            backdrop-filter: blur(3px);
            z-index: -1;
        }

        /* TARJETA GLASS */
        .register-card {
            background: rgba(255, 255, 255, 0.13);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-radius: 18px;
            padding: 35px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            box-shadow: 0 8px 24px rgba(0,0,0,0.35);
            color: #fff;
            width: 100%;
            max-width: 460px;
        }

        /* Logo */
        .register-logo {
            width: 160px;
            height: 160px;
            object-fit: contain;
            display: block;
            margin-left: auto !important;
            margin-right: auto !important;
            filter: drop-shadow(0px 4px 6px rgba(0,0,0,0.4));
        }

        /* Labels */
        .register-label {
            font-weight: 600;
            color: #fff !important;
        }

        /* Inputs */
        .form-control, select {
            border-radius: 8px;
            border: none;
            background: rgba(255,255,255,0.87) !important;
        }

        /* Botón */
        .register-btn {
            background-color: #000 !important;
            color: #FFFAF0 !important;
            font-weight: bold;
            border-radius: 8px;
            padding: 8px 20px;
        }

        .register-btn:hover {
            background-color: #222 !important;
        }

        /* Enlace */
        .link-login {
            color: #fff !important;
            font-weight: 600;
        }

        .link-login:hover {
            color: #f5d76e !important;
        }

        /* CENTRAR TODO EL CONTENIDO */
        .center-wrapper {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
    </style>


    <!-- CONTENEDOR CENTRAL -->
    <div class="center-wrapper">

        <!-- TARJETA -->
        <div class="register-card">

            <!-- LOGO CENTRADO -->
            <img src="{{ asset('images/Logo_fulbo.png') }}"
                 alt="Logo Fulbo"
                 class="register-logo mb-4">

            <!-- TÍTULO -->
            <h2 class="text-center mb-4" style="font-weight: bold; color:white;">
                Crear Cuenta
            </h2>

            <!-- FORM -->
            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- NAME -->
                <div class="mb-3">
                    <x-input-label for="name" :value="__('Nombre')" class="register-label" />
                    <x-text-input id="name" class="form-control mt-1"
                        type="text" name="name"
                        value="{{ old('name') }}" required />
                    <x-input-error :messages="$errors->get('name')" class="text-danger mt-1" />
                </div>

                <!-- EMAIL -->
                <div class="mb-3">
                    <x-input-label for="email" :value="__('Email')" class="register-label" />
                    <x-text-input id="email" class="form-control mt-1"
                        type="email" name="email"
                        value="{{ old('email') }}" required />
                    <x-input-error :messages="$errors->get('email')" class="text-danger mt-1" />
                </div>

                <!-- PASSWORD -->
                <div class="mb-3">
                    <x-input-label for="password" :value="__('Contraseña')" class="register-label" />
                    <x-text-input id="password" class="form-control mt-1"
                        type="password" name="password" required />
                    <x-input-error :messages="$errors->get('password')" class="text-danger mt-1" />
                </div>

                <!-- CONFIRM PASSWORD -->
                <div class="mb-3">
                    <x-input-label for="password_confirmation" :value="__('Confirmar Contraseña')" class="register-label" />
                    <x-text-input id="password_confirmation" class="form-control mt-1"
                        type="password" name="password_confirmation" required />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="text-danger mt-1" />
                </div>

                <!-- ROLE -->
                <div class="mb-4">
                    <x-input-label for="role_id" :value="__('Rol')" class="register-label" />
                    <select id="role_id" name="role_id" class="form-control mt-1" required>
                        <option value="">Seleccione un rol</option>
                        <option value="2">Entrenador</option>
                        <option value="3">Analista</option>
                        <option value="4">Aficionado</option>
                    </select>
                </div>

                <!-- FOOTER -->
                <div class="d-flex justify-content-between align-items-center">

                    <a href="{{ route('login') }}" class="link-login">
                        ¿Ya tienes cuenta?
                    </a>

                    <button class="btn register-btn">
                        Registrarse
                    </button>
                </div>

            </form>

        </div>
    </div>

</x-guest-layout>
