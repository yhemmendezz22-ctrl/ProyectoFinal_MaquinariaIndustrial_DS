@php
    $trabajos = [
        ['archivo' => 'trabajo1.jpg', 'categoria' => 'Preventivo',  'titulo' => 'Mantenimiento de compresor industrial'],
        ['archivo' => 'trabajo2.jpg', 'categoria' => 'Diagnóstico', 'titulo' => 'Revisión de torno CNC'],
        ['archivo' => 'trabajo3.jpg', 'categoria' => 'Correctivo',  'titulo' => 'Reparación de motor eléctrico'],
        ['archivo' => 'trabajo4.jpg', 'categoria' => 'Calibración', 'titulo' => 'Calibración de línea de producción'],
        ['archivo' => 'trabajo5.jpg', 'categoria' => 'Lubricación', 'titulo' => 'Lubricación de maquinaria pesada'],
        ['archivo' => 'trabajo6.jpg', 'categoria' => 'Preventivo',  'titulo' => 'Mantenimiento de bombas industriales'],
    ];
@endphp

<section id="galeria" class="im-section im-section-alt">
    <div class="container">
        <h2 class="im-title">Trabajos realizados</h2>
        <p class="im-subtitle">Algunos de los equipos que hemos atendido. Toque una foto para verla en grande.</p>

        <div class="row g-3">
            @foreach ($trabajos as $trabajo)
                <div class="col-12 col-md-6 col-lg-4">
                    {{-- El botón abre el modal y le pasa la foto y el título con data-* --}}
                    <button type="button" class="im-galeria-item"
                            data-bs-toggle="modal" data-bs-target="#modalGaleria"
                            data-img="{{ asset('img/' . $trabajo['archivo']) }}"
                            data-titulo="{{ $trabajo['titulo'] }}">
                        <img src="{{ asset('img/' . $trabajo['archivo']) }}"
                             alt="{{ $trabajo['titulo'] }}" loading="lazy">
                        <span class="im-galeria-zoom" aria-hidden="true"><i class="bi bi-zoom-in"></i></span>
                        <span class="im-galeria-caption">
                            <small>{{ $trabajo['categoria'] }}</small>
                            {{ $trabajo['titulo'] }}
                        </span>
                    </button>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Ventana emergente para ampliar la foto --}}
<div class="modal fade" id="modalGaleria" tabindex="-1" aria-labelledby="modalGaleriaTitulo" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title fs-5" id="modalGaleriaTitulo">Trabajo realizado</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body p-0">
                <img id="modalGaleriaImg" src="" alt="" class="img-fluid w-100">
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .im-galeria-item {
        position: relative;
        display: block;
        width: 100%;
        padding: 0;
        border: 0;
        overflow: hidden;
        border-radius: .5rem;
        background: var(--im-dark);
        cursor: zoom-in;
        aspect-ratio: 4 / 3;
    }
    .im-galeria-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .35s ease;
    }
    .im-galeria-item:hover img,
    .im-galeria-item:focus-visible img { transform: scale(1.06); }

    .im-galeria-caption {
        position: absolute;
        inset: auto 0 0 0;
        padding: 2.5rem 1rem .85rem;
        text-align: left;
        color: #fff;
        background: linear-gradient(to top, rgba(22,29,40,.92), rgba(22,29,40,0));
    }
    .im-galeria-caption small { display: block; color: var(--im-yellow); font-weight: 600; }

    .im-galeria-zoom {
        position: absolute;
        top: .75rem;
        right: .75rem;
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: var(--im-yellow);
        color: var(--im-dark);
        opacity: 0;
        transition: opacity .2s ease;
    }
    .im-galeria-item:hover .im-galeria-zoom,
    .im-galeria-item:focus-visible .im-galeria-zoom { opacity: 1; }

    @media (prefers-reduced-motion: reduce) {
        .im-galeria-item img, .im-galeria-zoom { transition: none; }
    }
</style>
@endpush

@push('scripts')
<script>
    (function () {
        var modal = document.getElementById('modalGaleria');
        if (!modal) { return; }

        modal.addEventListener('show.bs.modal', function (evento) {
            var boton = evento.relatedTarget;
            if (!boton) { return; }

            var imagen = document.getElementById('modalGaleriaImg');
            imagen.src = boton.getAttribute('data-img');
            imagen.alt = boton.getAttribute('data-titulo');
            document.getElementById('modalGaleriaTitulo').textContent = boton.getAttribute('data-titulo');
        });
    })();
</script>
@endpush