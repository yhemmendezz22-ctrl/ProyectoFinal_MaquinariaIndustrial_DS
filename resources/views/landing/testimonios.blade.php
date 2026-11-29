@php
    // TESTIMONIOS DE EJEMPLO; Se usan iniciales en lugar de fotos para no mostrar personas que no existen.
    $testimonios = [
        [
            'iniciales' => 'CM',
            'nombre'    => 'Carlos M.',
            'cargo'     => 'Jefe de mantenimiento · Planta de alimentos',
            'estrellas' => 5,
            'texto'     => 'Desde que tenemos el plan de mantenimiento preventivo, las paradas no programadas bajaron mucho. Los técnicos llegan puntuales y dejan un informe claro de cada revisión.',
        ],
        [
            'iniciales' => 'AR',
            'nombre'    => 'Ana R.',
            'cargo'     => 'Gerente de producción · Manufactura',
            'estrellas' => 5,
            'texto'     => 'Nos repararon un torno CNC en tiempo récord. Lo mejor fue el diagnóstico: nos explicaron la causa de la falla y cómo evitar que se repita.',
        ],
        [
            'iniciales' => 'LH',
            'nombre'    => 'Luis H.',
            'cargo'     => 'Supervisor de equipos · Construcción',
            'estrellas' => 5,
            'texto'     => 'Atienden compresores y generadores con mucho orden. La cotización fue rápida y el trabajo se entregó en la fecha acordada.',
        ],
    ];
@endphp

<section id="testimonios" class="im-section im-section-alt">
    <div class="container">
        <h2 class="im-title">Lo que dicen nuestros clientes</h2>
        <p class="im-subtitle">La confianza de quienes ya cuidan su producción con nosotros.</p>

        <div class="row row-cols-1 row-cols-md-3 g-4">
            @foreach ($testimonios as $t)
                <div class="col">
                    <figure class="card h-100 border-0 shadow-sm im-testimonio mb-0">
                        <div class="card-body d-flex flex-column p-4">

                            <i class="bi bi-quote im-testimonio-comilla" aria-hidden="true"></i>

                            {{-- Estrellas: se pintan llenas o vacías según 'estrellas' --}}
                            <div class="mb-3" role="img" aria-label="Calificación: {{ $t['estrellas'] }} de 5">
                                @for ($s = 1; $s <= 5; $s++)
                                    <i class="bi {{ $s <= $t['estrellas'] ? 'bi-star-fill' : 'bi-star' }} text-warning"></i>
                                @endfor
                            </div>

                            <blockquote class="mb-4 flex-grow-1">
                                <p class="mb-0">{{ $t['texto'] }}</p>
                            </blockquote>

                            <figcaption class="d-flex align-items-center gap-3">
                                <span class="im-avatar" aria-hidden="true">{{ $t['iniciales'] }}</span>
                                <span>
                                    <strong class="d-block">{{ $t['nombre'] }}</strong>
                                    <small class="text-muted">{{ $t['cargo'] }}</small>
                                </span>
                            </figcaption>

                        </div>
                    </figure>
                </div>
            @endforeach
        </div>
    </div>
</section>

@push('styles')
<style>
    .im-testimonio { border-top: 4px solid var(--im-yellow) !important; }
    .im-testimonio-comilla {
        font-size: 2.75rem;
        line-height: 1;
        color: var(--im-yellow);
        margin-bottom: .25rem;
    }
    .im-avatar {
        flex-shrink: 0;
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: var(--im-dark);
        color: var(--im-yellow);
        font-weight: 700;
        letter-spacing: .5px;
    }
</style>
@endpush