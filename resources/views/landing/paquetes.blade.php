<section id="paquetes" class="paquetes-section py-5" style="background-color: #f5f6f8;">

    <div class="container">


        <div class="text-center mb-5">

            <span class="text-warning fw-bold text-uppercase">
                Ahorra con nuestras soluciones
            </span>

            <h2 class="fw-bold mt-2" style="color: #1c2939;">
                Nuestros paquetes
            </h2>

            <p class="text-muted mx-auto" style="max-width: 650px;">
                Conoce nuestros paquetes de servicios diseñados
                para satisfacer las necesidades de tu industria.
            </p>

        </div>

        <div class="row g-4">

            @forelse($paquetes->take(3) as $paquete)
                <div class="col-md-6 col-lg-4">

                    <div class="card h-100 border-0 shadow-sm paquete-card">

                        <div class="card-body p-4">

                            <h4 class="fw-bold mb-3" style="color: #1c2939;">
                                {{ $paquete->nombre }}
                            </h4>

                            <p class="text-muted">
                                {{ $paquete->descripcion }}
                            </p>

                        </div>

                        <div class="card-footer bg-white border-0 px-4 pb-4">

                            <div class="d-flex justify-content-between align-items-center">

                                <div>
                                    <small class="text-muted">
                                        Precio
                                    </small>

                                    <h5 class="fw-bold text-warning mb-0">
                                        L. {{ number_format($paquete->precio, 2) }}
                                    </h5>
                                </div>

                                <a href="#contacto" class="btn btn-warning fw-semibold">
                                    Cotizar
                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12 text-center">
                    <p class="text-muted">
                        Actualmente no hay paquetes disponibles.
                    </p>
                </div>
            @endforelse

        </div>

        {{-- Mostrar los paquetes restantes --}}
        @if ($paquetes->count() > 3)

            <details class="mt-4">

                <summary class="btn btn-outline-warning fw-semibold">
                    Mostrar más paquetes
                </summary>

                <div class="row g-4 mt-2">

                    @foreach ($paquetes->skip(3) as $paquete)
                        <div class="col-md-4 col-lg-4">

                            <div class="card h-100 border-0 shadow-sm paquete-card">

                                <div class="card-body p-4">

                                    <h4 class="fw-bold mb-3" style="color: #1c2939;">
                                        {{ $paquete->nombre }}
                                    </h4>

                                    <p class="text-muted">
                                        {{ $paquete->descripcion }}
                                    </p>

                                </div>

                                <div class="card-footer bg-white border-0 px-4 pb-4">

                                    <div class="d-flex justify-content-between align-items-center">

                                        <div>
                                            <small class="text-muted">
                                                Precio
                                            </small>

                                            <h5 class="fw-bold text-warning mb-0">
                                                L. {{ number_format($paquete->precio, 2) }}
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
