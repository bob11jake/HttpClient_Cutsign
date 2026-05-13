<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('titulo', 'CutSign - Lengua de Señas')</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            margin: 0;
            background: #f8f9fa;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* NAVBAR */
        .navbar {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            padding: 0;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: #e94560 !important;
            letter-spacing: 1px;
        }

        .navbar-brand i {
            color: #e94560;
        }

        .navbar .nav-link {
            color: rgba(255,255,255,0.85) !important;
            font-weight: 500;
            padding: 1rem 1.2rem !important;
            transition: all 0.3s ease;
            position: relative;
        }

        .navbar .nav-link:hover,
        .navbar .nav-link.active {
            color: #fff !important;
            background: rgba(233, 69, 96, 0.2);
        }

        .navbar .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 60%;
            height: 3px;
            background: #e94560;
            border-radius: 3px 3px 0 0;
        }

        .navbar-toggler {
            border-color: rgba(255,255,255,0.3);
        }

        .navbar-toggler-icon {
            filter: invert(1);
        }

        /* CONTENIDO PRINCIPAL */
        .contenido-principal {
            flex: 1;
        }

        /* FOOTER */
        .footer {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            color: rgba(255,255,255,0.7);
            padding: 40px 0 20px;
            margin-top: auto;
        }

        .footer h5 {
            color: #e94560;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .footer a {
            color: rgba(255,255,255,0.6);
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer a:hover {
            color: #e94560;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 20px;
            margin-top: 30px;
        }

        /* ANIMACIONES */
        .fade-in {
            animation: fadeIn 0.6s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>

    @yield('estilos')

</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="{{ route('inicio') }}">
                <i class="bi bi-hand-index-thumb"></i> CutSign
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('inicio') ? 'active' : '' }}" href="{{ route('inicio') }}">
                            <i class="bi bi-house-door"></i> Inicio
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('nosotros') ? 'active' : '' }}" href="{{ route('nosotros') }}">
                            <i class="bi bi-people"></i> Nosotros
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('catalogo.*') ? 'active' : '' }}" href="{{ route('catalogo.index') }}">
                            <i class="bi bi-grid"></i> Catálogo
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contacto') ? 'active' : '' }}" href="{{ route('contacto') }}">
                            <i class="bi bi-envelope"></i> Contacto
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('carrito.*') ? 'active' : '' }}" href="{{ route('carrito.index') }}" style="position: relative;">
                            <i class="bi bi-cart3" style="font-size: 1.2rem;"></i> Carrito
                            @php $cantidadCarrito = count(session('carrito', [])); @endphp
                            @if($cantidadCarrito > 0)
                                <span class="badge rounded-pill" style="background:#e94560; position:absolute; top:5px; right:0; font-size:0.7rem;">{{ $cantidadCarrito }}</span>
                            @endif
                        </a>
                    </li>

                    {{-- AUTENTICACIÓN --}}
                    @if(session('auth_token'))
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" style="color:rgba(255,255,255,0.85)!important;">
                                <i class="bi bi-person-circle" style="font-size:1.1rem;"></i>
                                {{ session('auth_user.name', 'Usuario') }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" style="border:none; box-shadow:0 5px 20px rgba(0,0,0,0.15); border-radius:10px;">
                                <li><a class="dropdown-item" href="{{ route('perfil.index') }}"><i class="bi bi-person-gear"></i> Mi Perfil</a></li>
                                <li><a class="dropdown-item" href="{{ route('pedidos.index') }}"><i class="bi bi-bag-check"></i> Mis Pedidos</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('auth.logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right"></i> Cerrar Sesión</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('auth.login.form') ? 'active' : '' }}" href="{{ route('auth.login.form') }}">
                                <i class="bi bi-box-arrow-in-right"></i> Iniciar Sesión
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('auth.register.form') ? 'active' : '' }}" href="{{ route('auth.register.form') }}" style="background:#e94560; border-radius:20px; margin:5px 0; padding:6px 15px!important; color:white!important;">
                                <i class="bi bi-person-plus"></i> Registrarse
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <!-- CONTENIDO PRINCIPAL -->
    <div class="contenido-principal">
        @yield('contenido')
    </div>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <h5><i class="bi bi-hand-index-thumb"></i> CutSign</h5>
                    <p>Plataforma educativa para el aprendizaje de la Lengua de Señas Mexicana. Aprende de forma interactiva y divertida.</p>
                </div>
                <div class="col-md-4 mb-3">
                    <h5>Enlaces Rápidos</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('inicio') }}"><i class="bi bi-chevron-right"></i> Inicio</a></li>
                        <li><a href="{{ route('nosotros') }}"><i class="bi bi-chevron-right"></i> Nosotros</a></li>
                        <li><a href="{{ route('catalogo.index') }}"><i class="bi bi-chevron-right"></i> Catálogo</a></li>
                        <li><a href="{{ route('contacto') }}"><i class="bi bi-chevron-right"></i> Contacto</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-3">
                    <h5>Contacto</h5>
                    <p><i class="bi bi-geo-alt"></i> Universidad Tecnológica</p>
                    <p><i class="bi bi-envelope"></i> info@cutsign.edu.mx</p>
                    <p><i class="bi bi-telephone"></i> +52 (123) 456-7890</p>
                </div>
            </div>
            <div class="footer-bottom text-center">
                <p class="mb-0">&copy; {{ date('Y') }} CutSign - Todos los derechos reservados</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @yield('scripts')

</body>
</html>