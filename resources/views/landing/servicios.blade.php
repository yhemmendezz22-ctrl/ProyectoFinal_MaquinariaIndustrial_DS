<section id="servicios" class="servicios-section py-5">
    <div class="container">


        <div class="text-center mb-5">
            <span class="text-warning fw-bold text-uppercase">
                Lo que ofrecemos
            </span>

            <h2 class="fw-bold mt-2" style="color: #1c2939;">
                Nuestros servicios
            </h2>

            <p class="text-muted mx-auto" style="max-width: 650px;">
                Soluciones especializadas para mantener tu maquinaria
                industrial funcionando de manera eficiente y segura.
            </p>
        </div>

        {{-- Tarjetas de servicios --}}
        <div class="row g-4">
            @forelse($servicios->take(3) as $servicio)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm servicio-card">
                        <div class="card-body p-4">
                            <span class="badge bg-warning text-dark mb-3">
                                {{ $servicio->categoria }}
                            </span>

                            <h4 class="fw-bold">{{ $servicio->nombre }}</h4>

                            <p>{{ $servicio->descripcion }}</p>
                        </div>

                        <div class="card-footer bg-white border-0 p-4">
                            
                            <div class="d-flex justify-content-between align-items-center">

                                <div>
                                    <small class="text-muted">
                                        Precio
                                    </small>

                                    <h5 class="fw-bold text-warning mb-0">
                                        L. {{ number_format($servicio->precio_base, 2) }}
                                    </h5>
                                </div>

                                <a href="#contacto"
                                   class="btn btn-warning fw-semibold">
                                    Cotizar
                                </a>

                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p>No hay servicios disponibles.</p>
                </div>
            @endforelse
        </div>

        {{-- Mostrar los demás servicios --}}
        @if ($servicios->count() > 3)
            <details class="mt-4">
                <summary class="btn btn-outline-warning fw-semibold">
                    Mostrar más servicios
                </summary>

                <div class="row g-4 mt-2">
                    @foreach ($servicios->skip(3) as $servicio)
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 border-0 shadow-sm servicio-card">
                                <div class="card-body p-4">
                                    <span class="badge bg-warning text-dark mb-3">
                                        {{ $servicio->categoria }}
                                    </span>

                                    <h4 class="fw-bold">{{ $servicio->nombre }}</h4>

                                    <p>{{ $servicio->descripcion }}</p>
                                </div>

                                <div class="card-footer bg-white border-0 p-4">
                                    
                                    <div class="d-flex justify-content-between align-items-center">

                                        <div>
                                            <small class="text-muted">
                                                Precio
                                            </small>

                                            <h5 class="fw-bold text-warning mb-0">
                                                L. {{ number_format($servicio->precio_base, 2) }}
                                            </h5>
                                        </div>

                                        <a href="#contacto" class="btn btn-warning fw-semibold">
                                            Cotizar
                                        </a>

                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </details>
        @endif

    </div>
</section>
