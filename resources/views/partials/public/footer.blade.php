<footer class="im-footer">
    <div class="container py-5">
        <div class="row g-4">

            {{-- Columna 1: marca --}}
            <div class="col-lg-4">
                <a href="#inicio" class="d-inline-flex align-items-center fw-bold fs-5 text-white mb-3">
                    <img src="{{ asset('img/maquinaria-industrial-logo.png') }}"
                         alt="Logotipo de {{ config('empresa.nombre') }}" height="32" class="me-2">
                    INDUMAX <span class="text-warning ms-1">Industrial</span>
                </a>
                <p class="small mb-3">
                    Mantenimiento preventivo y correctivo de maquinaria industrial.
                    Diagnóstico, reparación, lubricación y calibración de equipos.
                </p>
                {{-- Redes sociales: cambiar href="#" por los enlaces reales --}}
                <div class="im-social d-flex gap-2">
                    <a href="#" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="https://wa.me/{{ config('empresa.whatsapp') }}" target="_blank" rel="noopener"
                       aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                </div>
            </div>

            {{-- Columna 2: navegación --}}
            <div class="col-6 col-lg-2">
                <h2 class="h6 fw-bold">Navegación</h2>
                <ul class="list-unstyled small d-grid gap-2 mb-0">
                    <li><a href="#inicio">Inicio</a></li>
                    <li><a href="#servicios">Servicios</a></li>
                    <li><a href="#paquetes">Paquetes</a></li>
                    <li><a href="#galeria">Galería</a></li>
                    <li><a href="#experiencia">Experiencia</a></li>
                    <li><a href="#contacto">Contacto</a></li>
                </ul>
            </div>

            {{-- Columna 3: servicios --}}
            <div class="col-6 col-lg-3">
                <h2 class="h6 fw-bold">Servicios</h2>
                <ul class="list-unstyled small d-grid gap-2 mb-0">
                    <li>Mantenimiento preventivo</li>
                    <li>Mantenimiento correctivo</li>
                    <li>Diagnóstico de fallas</li>
                    <li>Motores eléctricos</li>
                    <li>Sistemas hidráulicos y neumáticos</li>
                    <li>Lubricación y calibración</li>
                </ul>
            </div>

            {{-- Columna 4: contacto --}}
            <div class="col-lg-3">
                <h2 class="h6 fw-bold">Contacto</h2>
                <ul class="list-unstyled small d-grid gap-2 mb-0">
                    <li><i class="bi bi-geo-alt-fill text-warning me-2"></i>{{ config('empresa.direccion') }}</li>
                    <li><i class="bi bi-telephone-fill text-warning me-2"></i>{{ config('empresa.telefono') }}</li>
                    <li>
                        <a href="mailto:{{ config('empresa.correo') }}">
                            <i class="bi bi-envelope-fill text-warning me-2"></i>{{ config('empresa.correo') }}
                        </a>
                    </li>
                    <li><i class="bi bi-clock-fill text-warning me-2"></i>{{ config('empresa.horario') }}</li>
                </ul>
            </div>
        </div>
    </div>

    {{-- Franja inferior --}}
    <div class="im-footer-bottom">
        <div class="container py-3 d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
            <span>Politicas de Privacidad</span>
            <span>&copy; {{ date('Y') }} {{ config('empresa.nombre') }}. Todos los derechos reservados.</span>

            @if (Route::has('login'))
                @auth
                    <a href="{{ Route::has('dashboard') ? route('dashboard') : url('/dashboard') }}">Ir al dashboard</a>
                @else
                    <a href="{{ route('login') }}"><i class="bi bi-lock-fill me-1"></i>Acceso para empleados</a>
                @endauth
            @endif
        </div>
    </div>
</footer>