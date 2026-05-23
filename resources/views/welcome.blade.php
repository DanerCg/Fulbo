<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Fulbo — Inteligencia Táctica</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --verde:     #1a7a3c;
            --verde-claro: #23a352;
            --negro:     #0a0a0a;
            --gris-1:    #111111;
            --gris-2:    #1a1a1a;
            --gris-3:    #252525;
            --gris-4:    #333333;
            --blanco:    #f5f5f0;
            --blanco-2:  #c8c8c0;
            --acento:    #d4f53c;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            background: var(--negro);
            color: var(--blanco);
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* ── Fondo con patrón de cancha ──────────────────────────── */
        .campo-bg {
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
        }
        .campo-bg::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                linear-gradient(to bottom, rgba(10,10,10,0.97) 0%, rgba(10,10,10,0.85) 50%, rgba(10,10,10,0.97) 100%),
                repeating-linear-gradient(
                    to right,
                    transparent 0px, transparent 79px,
                    rgba(255,255,255,0.025) 79px, rgba(255,255,255,0.025) 80px
                ),
                repeating-linear-gradient(
                    to bottom,
                    transparent 0px, transparent 79px,
                    rgba(255,255,255,0.025) 79px, rgba(255,255,255,0.025) 80px
                );
        }
        .circulo-central {
            position: absolute;
            width: 340px;
            height: 340px;
            border: 1px solid rgba(255,255,255,0.04);
            border-radius: 50%;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }
        .linea-media {
            position: absolute;
            width: 100%;
            height: 1px;
            background: rgba(255,255,255,0.04);
            top: 50%;
        }

        /* ── Navbar ───────────────────────────────────────────────── */
        .navbar-fulbo {
            position: relative;
            z-index: 100;
            padding: 1.25rem 0;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            background: rgba(10,10,10,0.8);
            backdrop-filter: blur(12px);
        }
        .navbar-fulbo .nav-logo {
            height: 40px;
            object-fit: contain;
        }
        .btn-ingresar {
            background: var(--acento);
            color: var(--negro);
            font-family: 'DM Sans', sans-serif;
            font-weight: 600;
            font-size: 0.85rem;
            padding: 0.5rem 1.25rem;
            border-radius: 6px;
            border: none;
            text-decoration: none;
            transition: opacity 0.15s;
        }
        .btn-ingresar:hover { opacity: 0.85; color: var(--negro); }
        .btn-registrar {
            background: transparent;
            color: var(--blanco-2);
            font-family: 'DM Sans', sans-serif;
            font-weight: 500;
            font-size: 0.85rem;
            padding: 0.5rem 1.25rem;
            border-radius: 6px;
            border: 1px solid rgba(255,255,255,0.15);
            text-decoration: none;
            transition: border-color 0.15s, color 0.15s;
        }
        .btn-registrar:hover { border-color: rgba(255,255,255,0.4); color: var(--blanco); }

        /* ── Hero ─────────────────────────────────────────────────── */
        .hero {
            position: relative;
            z-index: 10;
            min-height: 88vh;
            display: flex;
            align-items: center;
        }
        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(212,245,60,0.1);
            border: 1px solid rgba(212,245,60,0.25);
            color: var(--acento);
            font-size: 0.75rem;
            font-weight: 500;
            letter-spacing: 0.08em;
            padding: 0.35rem 0.85rem;
            border-radius: 100px;
            margin-bottom: 1.5rem;
        }
        .hero-titulo {
            font-family: 'Bebas Neue', sans-serif;
            font-size: clamp(4rem, 9vw, 8rem);
            line-height: 0.92;
            letter-spacing: 0.01em;
            color: var(--blanco);
            margin-bottom: 1.5rem;
        }
        .hero-titulo .acento-texto {
            color: var(--acento);
            display: block;
        }
        .hero-subtitulo {
            font-size: 1.05rem;
            color: var(--blanco-2);
            font-weight: 300;
            max-width: 440px;
            line-height: 1.7;
            margin-bottom: 2.5rem;
        }
        .btn-hero-primary {
            background: var(--verde);
            color: #fff;
            font-weight: 600;
            font-size: 0.95rem;
            padding: 0.85rem 2rem;
            border-radius: 8px;
            border: none;
            text-decoration: none;
            transition: background 0.15s, transform 0.1s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-hero-primary:hover { background: var(--verde-claro); color: #fff; transform: translateY(-2px); }
        .btn-hero-ghost {
            background: transparent;
            color: var(--blanco-2);
            font-weight: 500;
            font-size: 0.95rem;
            padding: 0.85rem 1.5rem;
            border-radius: 8px;
            border: 1px solid rgba(255,255,255,0.12);
            text-decoration: none;
            transition: border-color 0.15s, color 0.15s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-hero-ghost:hover { border-color: rgba(255,255,255,0.35); color: var(--blanco); }

        /* ── Cancha visual lado derecho ──────────────────────────── */
        .cancha-visual {
            position: relative;
            width: 100%;
            max-width: 420px;
            margin: 0 auto;
        }
        .cancha-card {
            background: var(--gris-2);
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 20px;
            padding: 28px;
            position: relative;
            overflow: hidden;
        }
        .cancha-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: repeating-linear-gradient(
                to bottom,
                rgba(26,122,60,0.07) 0px, rgba(26,122,60,0.07) 32px,
                rgba(26,122,60,0.04) 32px, rgba(26,122,60,0.04) 64px
            );
            border-radius: 20px;
        }
        .cancha-mini {
            position: relative;
            width: 100%;
            height: 260px;
            border: 1.5px solid rgba(255,255,255,0.12);
            border-radius: 12px;
            overflow: hidden;
        }
        .cancha-mini .lm { position: absolute; width: 100%; height: 1.5px; background: rgba(255,255,255,0.12); top: 50%; }
        .cancha-mini .cc { position: absolute; width: 70px; height: 70px; border: 1.5px solid rgba(255,255,255,0.12); border-radius: 50%; top: 50%; left: 50%; transform: translate(-50%,-50%); }
        .cancha-mini .area-s { position: absolute; width: 100px; height: 44px; border: 1.5px solid rgba(255,255,255,0.12); left: 50%; transform: translateX(-50%); top: 0; border-top: none; border-radius: 0 0 8px 8px; }
        .cancha-mini .area-i { position: absolute; width: 100px; height: 44px; border: 1.5px solid rgba(255,255,255,0.12); left: 50%; transform: translateX(-50%); bottom: 0; border-bottom: none; border-radius: 8px 8px 0 0; }
        .jugador {
            position: absolute;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.55rem;
            font-weight: 700;
            transform: translate(-50%, -50%);
            border: 2px solid rgba(255,255,255,0.25);
        }
        .j-gk { background: #f59e0b; color: #422006; }
        .j-def { background: var(--verde); color: #fff; }
        .j-mid { background: #2563eb; color: #fff; }
        .j-att { background: #dc2626; color: #fff; }

        /* ── Stats flotantes ──────────────────────────────────────── */
        .stat-chip {
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 10px;
            padding: 10px 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .stat-chip .num { font-family: 'Bebas Neue', sans-serif; font-size: 1.6rem; color: var(--acento); line-height: 1; }
        .stat-chip .lbl { font-size: 0.72rem; color: var(--blanco-2); line-height: 1.4; }

        /* ── Features ─────────────────────────────────────────────── */
        .features-section {
            position: relative;
            z-index: 10;
            padding: 5rem 0;
            border-top: 1px solid rgba(255,255,255,0.05);
        }
        .section-label {
            font-size: 0.75rem;
            font-weight: 500;
            letter-spacing: 0.12em;
            color: var(--acento);
            text-transform: uppercase;
            margin-bottom: 0.5rem;
        }
        .section-titulo {
            font-family: 'Bebas Neue', sans-serif;
            font-size: clamp(2.2rem, 4vw, 3.5rem);
            color: var(--blanco);
            letter-spacing: 0.02em;
            line-height: 1;
            margin-bottom: 3.5rem;
        }
        .feature-item {
            background: var(--gris-2);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 16px;
            padding: 2rem;
            height: 100%;
            transition: border-color 0.2s, transform 0.2s;
            position: relative;
            overflow: hidden;
        }
        .feature-item::before {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 3px;
            background: var(--verde);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.25s;
        }
        .feature-item:hover {
            border-color: rgba(255,255,255,0.14);
            transform: translateY(-4px);
        }
        .feature-item:hover::before { transform: scaleX(1); }
        .feature-icono {
            width: 48px;
            height: 48px;
            background: rgba(26,122,60,0.15);
            border: 1px solid rgba(26,122,60,0.3);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            color: var(--verde-claro);
            margin-bottom: 1.25rem;
        }
        .feature-titulo {
            font-weight: 600;
            font-size: 1rem;
            color: var(--blanco);
            margin-bottom: 0.5rem;
        }
        .feature-desc {
            font-size: 0.875rem;
            color: var(--blanco-2);
            line-height: 1.65;
            font-weight: 300;
        }
        .feature-tag {
            display: inline-block;
            margin-top: 1rem;
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.06em;
            color: var(--acento);
            text-transform: uppercase;
        }

        /* ── IA Banner ────────────────────────────────────────────── */
        .ia-banner {
            position: relative;
            z-index: 10;
            margin: 0 0 5rem;
        }
        .ia-card {
            background: linear-gradient(135deg, var(--gris-2) 0%, var(--gris-3) 100%);
            border: 1px solid rgba(212,245,60,0.15);
            border-radius: 20px;
            padding: 3rem;
            position: relative;
            overflow: hidden;
        }
        .ia-card::after {
            content: 'IA';
            position: absolute;
            right: -20px;
            top: 50%;
            transform: translateY(-50%);
            font-family: 'Bebas Neue', sans-serif;
            font-size: 14rem;
            color: rgba(212,245,60,0.04);
            line-height: 1;
            pointer-events: none;
        }
        .ia-titulo {
            font-family: 'Bebas Neue', sans-serif;
            font-size: clamp(1.8rem, 3.5vw, 2.8rem);
            color: var(--blanco);
            line-height: 1.05;
            margin-bottom: 1rem;
        }
        .ia-titulo span { color: var(--acento); }
        .ia-desc {
            font-size: 0.95rem;
            color: var(--blanco-2);
            max-width: 460px;
            line-height: 1.7;
            font-weight: 300;
        }
        .ia-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 1.5rem;
        }
        .ia-pill {
            background: rgba(212,245,60,0.08);
            border: 1px solid rgba(212,245,60,0.2);
            color: var(--acento);
            font-size: 0.78rem;
            font-weight: 500;
            padding: 0.3rem 0.85rem;
            border-radius: 100px;
        }
        .ia-numero {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 3.5rem;
            color: var(--acento);
            line-height: 1;
        }
        .ia-numero-lbl {
            font-size: 0.8rem;
            color: var(--blanco-2);
            font-weight: 300;
        }

        /* ── Footer ───────────────────────────────────────────────── */
        footer {
            position: relative;
            z-index: 10;
            border-top: 1px solid rgba(255,255,255,0.06);
            padding: 2rem 0;
        }
        footer p { font-size: 0.8rem; color: rgba(255,255,255,0.3); }
    </style>
</head>

<body>

    <!-- Fondo cancha -->
    <div class="campo-bg">
        <div class="linea-media"></div>
        <div class="circulo-central"></div>
    </div>

    <!-- ── NAVBAR ──────────────────────────────────────────────────── -->
    <nav class="navbar-fulbo">
        <div class="container d-flex align-items-center justify-content-between">
            <a href="#">
                <img src="{{ asset('images/Logo_fulbo.png') }}" class="nav-logo" alt="Fulbo">
            </a>
            <div class="d-flex align-items-center gap-2">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn-ingresar">
                            <i class="bi bi-grid-fill me-1"></i> Dashboard
                        </a>
                    @else
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn-registrar">Registrarse</a>
                        @endif
                        <a href="{{ route('login') }}" class="btn-ingresar">Iniciar Sesión</a>
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <!-- ── HERO ────────────────────────────────────────────────────── -->
    <section class="hero">
        <div class="container">
            <div class="row align-items-center g-5">

                <!-- Texto -->
                <div class="col-lg-6">
                    <div class="hero-badge">
                        <i class="bi bi-cpu-fill"></i>
                        IA Táctica para el Fútbol Boliviano
                    </div>
                    <h1 class="hero-titulo">
                        Tu próximo
                        <span class="acento-texto">partido,</span>
                        analizado.
                    </h1>
                    <p class="hero-subtitulo">
                        Fulbo analiza los patrones de juego del rival y te entrega recomendaciones tácticas precisas para atacar, defender y ganar.
                    </p>
                    <div class="d-flex align-items-center gap-3 flex-wrap">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn-hero-primary">
                                <i class="bi bi-grid-fill"></i> Ir al Dashboard
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="btn-hero-primary">
                                <i class="bi bi-person-plus-fill"></i> Empezar gratis
                            </a>
                            <a href="{{ route('login') }}" class="btn-hero-ghost">
                                Iniciar sesión <i class="bi bi-arrow-right"></i>
                            </a>
                        @endauth
                    </div>
                </div>

                <!-- Cancha visual -->
                <div class="col-lg-6 d-none d-lg-block">
                    <div class="cancha-visual">
                        <div class="cancha-card">
                            <!-- Chip encima -->
                            <div class="d-flex justify-content-between align-items-center mb-3" style="position:relative;z-index:2;">
                                <span style="font-size:0.78rem;color:var(--blanco-2);font-weight:500;">Análisis en tiempo real</span>
                                <span style="background:rgba(212,245,60,0.1);border:1px solid rgba(212,245,60,0.25);color:var(--acento);font-size:0.7rem;padding:3px 10px;border-radius:100px;">● LIVE</span>
                            </div>

                            <!-- Cancha mini -->
                            <div class="cancha-mini" style="position:relative;z-index:2;">
                                <div class="lm"></div>
                                <div class="cc"></div>
                                <div class="area-s"></div>
                                <div class="area-i"></div>
                                <!-- Portero -->
                                <div class="jugador j-gk" style="left:50%;top:88%;">GK</div>
                                <!-- Defensas 4 -->
                                <div class="jugador j-def" style="left:15%;top:72%;"></div>
                                <div class="jugador j-def" style="left:38%;top:72%;"></div>
                                <div class="jugador j-def" style="left:62%;top:72%;"></div>
                                <div class="jugador j-def" style="left:85%;top:72%;"></div>
                                <!-- Medios 3 -->
                                <div class="jugador j-mid" style="left:22%;top:50%;"></div>
                                <div class="jugador j-mid" style="left:50%;top:50%;"></div>
                                <div class="jugador j-mid" style="left:78%;top:50%;"></div>
                                <!-- Delanteros 3 -->
                                <div class="jugador j-att" style="left:18%;top:28%;"></div>
                                <div class="jugador j-att" style="left:50%;top:24%;"></div>
                                <div class="jugador j-att" style="left:82%;top:28%;"></div>
                            </div>

                            <!-- Stats abajo -->
                            <div class="row g-2 mt-3" style="position:relative;z-index:2;">
                                <div class="col-4">
                                    <div class="stat-chip">
                                        <div>
                                            <div class="num">4-3-3</div>
                                            <div class="lbl">Formación sugerida</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="stat-chip">
                                        <div>
                                            <div class="num">78%</div>
                                            <div class="lbl">Confianza IA</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="stat-chip">
                                        <div>
                                            <div class="num">10</div>
                                            <div class="lbl">Partidos analizados</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ── FEATURES ────────────────────────────────────────────────── -->
    <section class="features-section">
        <div class="container">
            <div class="text-center mb-5">
                <div class="section-label">Herramientas</div>
                <div class="section-titulo">Todo lo que necesita<br>tu cuerpo técnico</div>
            </div>
            <div class="row g-4">

                <div class="col-md-4">
                    <div class="feature-item">
                        <div class="feature-icono"><i class="bi bi-cpu-fill"></i></div>
                        <div class="feature-titulo">Recomendaciones con IA</div>
                        <div class="feature-desc">Analizamos los últimos partidos del rival y generamos un plan táctico personalizado: cómo atacar, cómo defender y qué formación usar.</div>
                        <span class="feature-tag">⚡ Nuevo</span>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="feature-item">
                        <div class="feature-icono"><i class="bi bi-diagram-3-fill"></i></div>
                        <div class="feature-titulo">Tácticas Avanzadas</div>
                        <div class="feature-desc">Crea y guarda sistemas tácticos completos con posiciones en cancha, roles de balón parado, estilos ofensivos y defensivos.</div>
                        <span class="feature-tag">Tácticas</span>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="feature-item">
                        <div class="feature-icono"><i class="bi bi-people-fill"></i></div>
                        <div class="feature-titulo">Gestión de Plantilla</div>
                        <div class="feature-desc">Administra tu equipo completo: jugadores, posiciones, estadísticas individuales y control de la banca.</div>
                        <span class="feature-tag">Jugadores</span>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="feature-item">
                        <div class="feature-icono"><i class="bi bi-bar-chart-line-fill"></i></div>
                        <div class="feature-titulo">Análisis de Partidos</div>
                        <div class="feature-desc">Registra resultados, estadísticas, goleadores y notas tácticas de cada partido para alimentar el sistema de IA.</div>
                        <span class="feature-tag">Estadísticas</span>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="feature-item">
                        <div class="feature-icono"><i class="bi bi-graph-up-arrow"></i></div>
                        <div class="feature-titulo">Tendencias del Rival</div>
                        <div class="feature-desc">Detecta automáticamente fortalezas, debilidades, formaciones habituales y tendencia ofensiva o defensiva del equipo contrario.</div>
                        <span class="feature-tag">Inteligencia</span>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="feature-item">
                        <div class="feature-icono"><i class="bi bi-globe-americas"></i></div>
                        <div class="feature-titulo">Liga Boliviana y más</div>
                        <div class="feature-desc">Datos de la División Profesional boliviana con expansión planificada a las principales ligas del mundo.</div>
                        <span class="feature-tag">Bolivia 🇧🇴</span>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ── IA BANNER ───────────────────────────────────────────────── -->
    <div class="ia-banner">
        <div class="container">
            <div class="ia-card">
                <div class="row align-items-center g-4">
                    <div class="col-lg-7">
                        <div class="section-label mb-2">Inteligencia Artificial</div>
                        <div class="ia-titulo">
                            Más de <span>500 partidos</span><br>
                            entrenando tu ventaja
                        </div>
                        <p class="ia-desc">
                            El modelo analiza temporadas completas de la liga boliviana para detectar patrones que el ojo humano no puede procesar. Cada recomendación está respaldada por datos reales.
                        </p>
                        <div class="ia-pills">
                            <span class="ia-pill">Análisis de forma reciente</span>
                            <span class="ia-pill">Detección de debilidades</span>
                            <span class="ia-pill">Formación sugerida</span>
                            <span class="ia-pill">Alertas tácticas</span>
                            <span class="ia-pill">Gráfico radar del rival</span>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="row g-3">
                            <div class="col-6">
                                <div style="background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.08);border-radius:14px;padding:1.5rem;text-align:center;">
                                    <div class="ia-numero">501</div>
                                    <div class="ia-numero-lbl">Partidos analizados</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div style="background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.08);border-radius:14px;padding:1.5rem;text-align:center;">
                                    <div class="ia-numero">17</div>
                                    <div class="ia-numero-lbl">Equipos bolivianos</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div style="background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.08);border-radius:14px;padding:1.5rem;text-align:center;">
                                    <div class="ia-numero">95%</div>
                                    <div class="ia-numero-lbl">Confianza máxima</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div style="background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.08);border-radius:14px;padding:1.5rem;text-align:center;">
                                    <div class="ia-numero">3+</div>
                                    <div class="ia-numero-lbl">Temporadas de datos</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ── FOOTER ──────────────────────────────────────────────────── -->
    <footer>
        <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
            <img src="{{ asset('images/Logo_fulbo.png') }}" height="32" alt="Fulbo">
            <p class="mb-0">© {{ date('Y') }} Fulbo. Inteligencia táctica para el fútbol boliviano.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>