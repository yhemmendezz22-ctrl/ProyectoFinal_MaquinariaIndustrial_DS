@php
    // Cada diapositiva es un elemento del arreglo. Para agregar otra, copiar un bloque.
    $slides = [
        [
            'imagen' => 'img/hero.jpg',
            'icono'  => 'bi-gear-wide-connected',
            'tag'    => 'Mantenimiento preventivo y correctivo',
            'titulo' => 'Que su maquinaria nunca se detenga',
            'texto'  => 'Reducimos las paradas inesperadas, alargamos la vida de sus equipos y cuidamos su producción con revisiones programadas.',
            'boton1' => ['texto' => 'Solicitar cotización', 'href' => '#contacto'],
            'boton2' => ['texto' => 'Ver servicios',        'href' => '#servicios'],
        ],
        [
            'imagen' => 'img/hero-2.jpg',
            'icono'  => 'bi-tools',
            'tag'    => 'Reparación de averías',
            'titulo' => 'Su línea de producción, de vuelta en marcha',
            'texto'  => 'Atendemos fallas en motores eléctricos, sistemas hidráulicos y neumáticos para que su equipo vuelva a producir en el menor tiempo.',
            'boton1' => ['texto' => 'Ver paquetes',         'href' => '#paquetes'],
            'boton2' => ['texto' => 'Solicitar cotización', 'href' => '#contacto'],
        ],
        [
            'imagen' => 'img/hero-3.jpg',
            'icono'  => 'bi-search',
            'tag'    => 'Diagnóstico de fallas',
            'titulo' => 'Detectamos el problema antes de que pare su planta',
            'texto'  => 'Inspección y diagnóstico técnico con informe de hallazgos y recomendaciones para cada máquina.',
            'boton1' => ['texto' => 'Hablar con un técnico', 'href' => '#contacto'],
            'boton2' => ['texto' => 'Ver trabajos realizados', 'href' => '#galeria'],
        ],
    ];
@endphp

<header id="inicio">
    <div id="heroCarousel" class="carousel slide carousel-fade im-hero"
         data-bs-ride="carousel" aria-label="Presentación de la empresa">

        {{-- Puntos indicadores --}}
        <div class="carousel-indicators">
            @foreach ($slides as $i => $slide)
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="{{ $i }}"
                        class="{{ $i === 0 ? 'active' : '' }}"
                        @if ($i === 0) aria-current="true" @endif
                        aria-label="Diapositiva {{ $i + 1 }}"></button>
            @endforeach
        </div>

        {{-- Diapositivas --}}
        <div class="carousel-inner">
            @foreach ($slides as $i => $slide)
                <div class="carousel-item {{ $i === 0 ? 'active' : '' }}" data-bs-interval="6500">
                    <div class="im-hero-slide d-flex align-items-center"
                         style="--im-img: url('{{ asset($slide['imagen']) }}');">
                        <div class="container">
                            <div class="row">
                                <div class="col-lg-8">
                                    <p class="im-hero-tag mb-3">
                                        <i class="bi {{ $slide['icono'] }} text-warning"></i>{{ $slide['tag'] }}
                                    </p>

                                    {{-- Solo la primera diapositiva lleva <h1> (un h1 por página, por SEO) --}}
                                    @if ($i === 0)
                                        <h1>{{ $slide['titulo'] }}</h1>
                                    @else
                                        <p class="h1 fw-bold">{{ $slide['titulo'] }}</p>
                                    @endif

                                    <p class="lead mt-3">{{ $slide['texto'] }}</p>

                                    <div class="mt-4 d-flex flex-wrap gap-2">
                                        <a href="{{ $slide['boton1']['href'] }}" class="btn btn-warning btn-lg fw-semibold">
                                            {{ $slide['boton1']['texto'] }}
                                        </a>
                                        <a href="{{ $slide['boton2']['href'] }}" class="btn btn-outline-light btn-lg">
                                            {{ $slide['boton2']['texto'] }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Flechas --}}
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Anterior</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Siguiente</span>
        </button>
    </div>
</header>