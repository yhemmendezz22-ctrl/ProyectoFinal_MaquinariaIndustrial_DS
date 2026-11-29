@php
    // Los datos salen de config/empresa.php
    $telefonoLimpio = preg_replace('/[^\d+]/', '', config('empresa.telefono'));

    $datos = [
        [
            'icono'  => 'bi-telephone-fill',
            'titulo' => 'Teléfono',
            'texto'  => config('empresa.telefono'),
            'href'   => 'tel:' . $telefonoLimpio,
        ],
        [
            'icono'  => 'bi-envelope-fill',
            'titulo' => 'Correo',
            'texto'  => config('empresa.correo'),
            'href'   => 'mailto:' . config('empresa.correo') . '?subject=' . rawurlencode('Solicitud de información'),
        ],
        [
            'icono'  => 'bi-geo-alt-fill',
            'titulo' => 'Dirección',
            'texto'  => config('empresa.direccion'),
            'href'   => null,
        ],
        [
            'icono'  => 'bi-clock-fill',
            'titulo' => 'Horario de atención',
            'texto'  => config('empresa.horario'),
            'href'   => null,
        ],
    ];

    $mensajeWhatsapp = 'Hola, quisiera información sobre sus servicios de mantenimiento de maquinaria industrial.';
@endphp

<section id="contacto" class="im-section im-contacto">
    <div class="container">
        <h2 class="im-title">¿Necesita una cotización?</h2>
        <p class="im-subtitle">Cuéntenos sobre su maquinaria y le responderemos a la brevedad.</p>

        {{-- Tarjetas con los datos de contacto --}}
        <div class="row g-3 mb-5">
            @foreach ($datos as $dato)
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="im-contacto-card">
                        <span class="im-contacto-icono" aria-hidden="true"><i class="bi {{ $dato['icono'] }}"></i></span>
                        <h3>{{ $dato['titulo'] }}</h3>
                        @if ($dato['href'])
                            <a href="{{ $dato['href'] }}">{{ $dato['texto'] }}</a>
                        @else
                            <p>{{ $dato['texto'] }}</p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Botones de acción --}}
        <div class="d-flex flex-wrap justify-content-center gap-3">
            {{-- Abre el formulario de cotización--}}
            <button type="button" class="btn btn-warning btn-lg fw-semibold"
                    data-bs-toggle="modal" data-bs-target="#modalCotizacion">
                <i class="bi bi-clipboard-check me-2"></i>Solicitar cotización
            </button>

            <a class="btn btn-outline-light btn-lg" target="_blank" rel="noopener"
               href="https://wa.me/{{ config('empresa.whatsapp') }}?text={{ rawurlencode($mensajeWhatsapp) }}">
                <i class="bi bi-whatsapp me-2"></i>Escribir por WhatsApp
            </a>
        </div>
    </div>
</section>

{{-- Formulario emergente y botón de whatsApp. Si el archivo no existe, se ignora. --}}
@includeIf('landing.cotizacion')

@push('styles')
<style>
    .im-contacto { background: var(--im-dark); color: #fff; }
    .im-contacto .im-subtitle { color: rgba(255,255,255,.75); }

    .im-contacto-card {
        height: 100%;
        padding: 1.5rem 1rem;
        text-align: center;
        border: 1px solid rgba(255,255,255,.14);
        border-radius: .5rem;
        background: rgba(255,255,255,.05);
    }
    .im-contacto-card h3 { font-size: 1rem; font-weight: 600; margin-bottom: .35rem; }
    .im-contacto-card p,
    .im-contacto-card a {
        margin: 0;
        color: rgba(255,255,255,.8);
        text-decoration: none;
        overflow-wrap: anywhere;
    }
    .im-contacto-card a:hover { color: var(--im-yellow); }

    .im-contacto-icono {
        width: 56px;
        height: 56px;
        margin: 0 auto 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: var(--im-yellow);
        color: var(--im-dark);
        font-size: 1.5rem;
    }
</style>
@endpush