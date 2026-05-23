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
            background: rgba(0,0,0,0.35); /* tono oscuro */
            backdrop-filter: blur(3px); /* desenfoque */
            z-index: -1;
        }

        /* TARJETA ESTILO PROFESIONAL */
        .login-card {
            background: rgba(255, 255, 255, 0.13); /* más transparente */
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-radius: 18px;
            padding: 35px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            box-shadow: 0 8px 24px rgba(0,0,0,0.35);
            color: #fff; /* texto blanco */
        }

        /* Logo */
        .login-logo {
            width: 170px;
            height: 170px;
            object-fit: contain;
            filter: drop-shadow(0px 4px 6px rgba(0, 0, 0, 0.4));
        }

        /* Labels */
        .login-label {
            font-weight: 600;
            color: #fff !important;
        }

        /* Inputs */
        .form-control {
            border-radius: 8px;
            border: none;
            background: rgba(255, 255, 255, 0.85);
        }

        /* Botón */
        .login-btn {
            background-color: #000 !important;
            color: #FFFAF0 !important;
            font-weight: bold;
            border-radius: 8px;
            width: 140px;
        }

        .login-btn:hover {
            background-color: #222 !important;
        }

        /* Checkbox */
        .form-check-label {
            color: #fff !important;
        }
    </style>

    <!-- CONTENEDOR CENTRAL -->
    <div class="min-h-screen d-flex justify-content-center align-items-center">

        <!-- TARJETA -->
        <div class="login-card w-100" style="max-width: 440px;">

            <!-- LOGO -->
            <div class="text-center mb-4">
                <img src="{{ asset('images/Logo_fulbo.png') }}"
                     alt="Logo Fulbo"
                     class="login-logo">
            </div>

            <!-- Status -->
            <x-auth-session-status class="mb-3 text-white" :status="session('status')" />

            <!-- FORMULARIO -->
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- EMAIL -->
                <div class="mb-3">
                    <x-input-label for="email" :value="__('Email')" class="login-label" />
                    <x-text-input id="email"
                        class="form-control mt-1"
                        type="email" name="email" :value="old('email')" required autofocus />
                    <x-input-error :messages="$errors->get('email')" class="text-danger mt-1" />
                </div>

                <!-- CONTRASEÑA -->
                <div class="mb-3">
                    <x-input-label for="password" :value="__('Contraseña')" class="login-label" />
                    <x-text-input id="password"
                        class="form-control mt-1"
                        type="password" name="password" required />
                    <x-input-error :messages="$errors->get('password')" class="text-danger mt-1" />
                </div>

                <!-- RECORDARME -->
                <div class="form-check mb-3">
                    <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
                    <label class="form-check-label" for="remember_me">
                        Recordarme
                    </label>
                </div>

                <!-- BOTÓN -->
                <div class="d-flex justify-content-center">
                    <button class="btn login-btn px-4 py-2">
                        Entrar
                    </button>
                </div>
            </form>

        </div>
    </div>

</x-guest-layout>
