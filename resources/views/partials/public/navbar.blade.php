<nav id="navbarPublico" class="navbar navbar-expand-lg sticky-top im-navbar" data-bs-theme="dark">
    <div class="container">

        {{-- Logotipo y nombre --}}
        <a class="navbar-brand fw-bold d-flex align-items-center" href="#inicio">
            <img src="{{ asset('img/maquinaria-industrial-logo.png') }}"
                 alt="Logotipo de {{ config('empresa.nombre') }}"
                 height="36" class="me-2">
            INDUMAX <span class="text-warning ms-1">Industrial</span>
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#menuPrincipal"
                aria-controls="menuPrincipal" aria-expanded="false" aria-label="Abrir menú">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuPrincipal">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                <li class="nav-item"><a class="nav-link" href="#inicio">Inicio</a></li>
                <li class="nav-item"><a class="nav-link" href="#servicios">Servicios</a></li>
                <li class="nav-item"><a class="nav-link" href="#paquetes">Paquetes</a></li>
                <li class="nav-item"><a class="nav-link" href="#galeria">Galería</a></li>
                <li class="nav-item"><a class="nav-link" href="#experiencia">Experiencia</a></li>
                <li class="nav-item"><a class="nav-link" href="#contacto">Contacto</a></li>

                <li class="nav-item ms-lg-3 my-1">
                    <a class="btn btn-warning btn-sm fw-semibold" href="#contacto">Solicitar cotización</a>
                </li>

                {{-- Lógica tomada del welcome: si existe la ruta login,
                     invitado -> "Ingresar"; usuario con sesión -> "Dashboard".
                     No se muestra "Register": solo entran empleados autorizados. --}}
                @if (Route::has('login'))
                    <li class="nav-item ms-lg-2 my-1">
                        @auth
                            <a class="btn btn-outline-light btn-sm"
                               href="{{ Route::has('dashboard') ? route('dashboard') : url('/dashboard') }}">
                                <i class="bi bi-speedometer2 me-1"></i>Dashboard
                            </a>
                        @else
                            <a class="btn btn-outline-light btn-sm" href="{{ route('login') }}">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Ingresar
                            </a>
                        @endauth
                    </li>
                @endif
            </ul>
        </div>
    </div>
</nav>

@push('scripts')
<script>
    // En celular: al tocar un enlace del menú, el menú se cierra solo
    document.querySelectorAll('#menuPrincipal .nav-link').forEach(function (enlace) {
        enlace.addEventListener('click', function () {
            var menu = document.getElementById('menuPrincipal');
            var instancia = bootstrap.Collapse.getInstance(menu);
            if (instancia && menu.classList.contains('show')) { instancia.hide(); }
        });
    });
</script>
@endpush