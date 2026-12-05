<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Panel') — Maquinaria Industrial</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap-icons/font/bootstrap-icons.min.css') }}" rel="stylesheet">

    <style>
        :root {
            --im-dark: #1f2937;
            --im-darker: #161d28;
            --im-yellow: #ffc107;
            --im-steel: #6b7685;
            --im-light: #f4f5f7;
            --bs-font-sans-serif: "Instrument Sans", system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }

        body {
            background-color: var(--im-light);
            color: var(--im-dark);
            font-family: var(--bs-font-sans-serif);
        }

        .im-navbar {
            background-color: var(--im-darker);
            border-bottom: 3px solid var(--im-yellow);
        }

        .im-navbar .navbar-brand {
            color: #fff;
            font-weight: 700;
        }

        .im-navbar .nav-link {
            color: rgba(255, 255, 255, .78);
            font-weight: 500;
        }

        .im-navbar .nav-link:hover,
        .im-navbar .nav-link.active {
            color: var(--im-yellow);
        }

        .im-page-header {
            background-color: var(--im-dark);
            color: #fff;
            border-bottom: 4px solid var(--im-yellow);
            padding: 1.5rem 0;
            margin-bottom: 1.5rem;
        }

        .im-card {
            border: 0;
            border-top: 3px solid var(--im-yellow);
            border-radius: .5rem;
            box-shadow: 0 .25rem .75rem rgba(22, 29, 40, .06);
            background-color: #fff;
        }

        .btn-im-primary {
            background-color: var(--im-yellow);
            border-color: var(--im-yellow);
            color: var(--im-darker);
            font-weight: 600;
        }

        .btn-im-primary:hover,
        .btn-im-primary:focus {
            background-color: #e0a800;
            border-color: #e0a800;
            color: var(--im-darker);
        }

        .im-table thead th {
            background-color: var(--im-darker);
            color: #fff;
            font-weight: 600;
            font-size: .85rem;
            text-transform: uppercase;
            letter-spacing: .03em;
            border: 0;
            white-space: nowrap;
        }

        .im-table tbody td {
            vertical-align: middle;
        }

        a:focus-visible,
        button:focus-visible,
        input:focus-visible,
        select:focus-visible {
            outline: 3px solid var(--im-yellow);
            outline-offset: 2px;
        }
    </style>

    @stack('styles')
</head>

<body>
    <nav class="navbar navbar-expand-lg im-navbar sticky-top">
        <div class="container-fluid px-4">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('clientes.index') }}">
                <i class="bi bi-gear-wide-connected text-warning"></i>
                <span>Panel Industrial</span>
            </a>

            <button class="navbar-toggler border-secondary text-white" type="button" data-bs-toggle="collapse"
                data-bs-target="#panelNav" aria-controls="panelNav" aria-expanded="false"
                aria-label="Alternar navegación">
                <i class="bi bi-list fs-4"></i>
            </button>

            <div class="collapse navbar-collapse" id="panelNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                            href="{{ route('dashboard') }}">
                            <i class="bi bi-speedometer2 me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('clientes.*') ? 'active' : '' }}"
                            href="{{ route('clientes.index') }}">
                            <i class="bi bi-people me-1"></i>Clientes
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('servicios.*') ? 'active' : '' }}"
                            href="{{ route('servicios.index') }}">
                            <i class="bi bi-tools me-1"></i>Servicios
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('maquinaria.*', 'clientes.maquinaria') ? 'active' : '' }}"
                            href="{{ route('maquinaria.index') }}">
                            <i class="bi bi-people me-1"></i>Maquinaria
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('paquetes.*') ? 'active' : '' }}"
                            href="{{ route('paquetes.index') }}">
                            <i class="bi bi-box-seam me-1"></i>Paquetes
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('ordenes.*', 'maquinaria.historial') ? 'active' : '' }}"
                            href="{{ route('ordenes.index') }}">
                            <i class="bi bi-clipboard-check me-1"></i>Ordenes
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('pagos.*') ? 'active' : '' }}"
                            href="{{ route('pagos.index') }}">
                            <i class="bi bi-cash-stack me-1"></i>Pagos
                        </a>
                    </li>

                    @auth
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-warning ms-lg-2">
                                    <i class="bi bi-box-arrow-right me-1"></i>Salir ({{ Auth::user()->name }})
                                </button>
                            </form>
                        </li>
                    @endauth
                </ul>
                </a>
                </li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="im-page-header">
        <div class="container-fluid px-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="h3 mb-1 fw-bold">@yield('page_title', 'Gestión')</h1>
                <p class="mb-0 text-white-50 small">@yield('page_subtitle')</p>
            </div>
            <div>
                @yield('page_actions')
            </div>
        </div>
    </header>

    <main class="container-fluid px-4 pb-5">
        @if (session('status'))
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-check-circle-fill fs-5"></i>
                <div>{{ session('status') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <div class="d-flex align-items-center gap-2 fw-semibold mb-1">
                    <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                    <span>Revisa los datos ingresados:</span>
                </div>
                <ul class="mb-0 ps-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    @stack('scripts')
</body>

</html>
