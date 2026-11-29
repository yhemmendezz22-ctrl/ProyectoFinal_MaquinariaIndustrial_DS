@php
    $accesos = [
        ['icono' => 'bi-wrench-adjustable-circle', 'titulo' => 'Servicios',   'texto' => 'Lo que hacemos por su maquinaria', 'href' => '#servicios'],
        ['icono' => 'bi-box-seam',                 'titulo' => 'Paquetes',    'texto' => 'Planes de mantenimiento',          'href' => '#paquetes'],
        ['icono' => 'bi-camera',                   'titulo' => 'Trabajos',    'texto' => 'Equipos que hemos atendido',       'href' => '#galeria'],
        ['icono' => 'bi-chat-left-text',           'titulo' => 'Cotización',  'texto' => 'Cuéntenos qué necesita',           'href' => '#contacto'],
    ];
@endphp

<section class="im-accesos" aria-label="Accesos rápidos">
    <div class="container">
        <div class="row row-cols-2 row-cols-lg-4 g-3">
            @foreach ($accesos as $acceso)
                <div class="col">
                    <div class="card h-100 border-0 shadow im-acceso text-center">
                        <div class="card-body py-4">
                            <i class="bi {{ $acceso['icono'] }} fs-1" aria-hidden="true"></i>
                            <h2 class="h6 fw-bold mt-2 mb-1">{{ $acceso['titulo'] }}</h2>
                            <p class="small text-muted mb-0">{{ $acceso['texto'] }}</p>
                            {{-- stretched-link: toda la tarjeta es clicable --}}
                            <a href="{{ $acceso['href'] }}" class="stretched-link"
                               aria-label="Ir a {{ $acceso['titulo'] }}"></a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>