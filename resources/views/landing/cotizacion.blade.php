{{--Formulario de cotización (modal) y el botón de WhatsApp.
     Se incluye desde landing/contacto.blade.php con @includeIf.
     El formulario no guarda datos en la base: valida en el navegador y arma
     el mensaje para enviarlo por correo o por WhatsApp--}}

{{-- Botón flotante de WhatsApp (visible en toda la página) --}}
<a class="im-whatsapp-flotante" target="_blank" rel="noopener"
   href="https://wa.me/{{ config('empresa.whatsapp') }}?text={{ rawurlencode('Hola, quisiera información sobre sus servicios de mantenimiento.') }}"
   aria-label="Chatear por WhatsApp" title="Chatear por WhatsApp">
    <i class="bi bi-whatsapp" aria-hidden="true"></i>
</a>

{{-- Modal con el formulario --}}
<div class="modal fade" id="modalCotizacion" tabindex="-1" aria-labelledby="modalCotizacionTitulo" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">

            <div class="modal-header">
                <h3 class="modal-title fs-5" id="modalCotizacionTitulo">
                    <i class="bi bi-clipboard-check text-warning me-2"></i>Solicitar cotización
                </h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>

            <div class="modal-body">
                <p class="text-muted small">Los campos con <span class="text-danger">*</span> son obligatorios.</p>

                {{-- novalidate desactiva los avisos feos del navegador y usamos los de Bootstrap --}}
                <form id="formCotizacion" class="needs-validation" novalidate>
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label for="cotNombre" class="form-label">Nombre completo <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="cotNombre" name="nombre"
                                   required minlength="3" maxlength="80" autocomplete="name">
                            <div class="invalid-feedback">Escriba su nombre (mínimo 3 letras).</div>
                        </div>

                        <div class="col-md-6">
                            <label for="cotEmpresa" class="form-label">Empresa <span class="text-muted">(opcional)</span></label>
                            <input type="text" class="form-control" id="cotEmpresa" name="empresa"
                                   maxlength="80" autocomplete="organization">
                        </div>

                        <div class="col-md-6">
                            <label for="cotTelefono" class="form-label">Teléfono <span class="text-danger">*</span></label>
                            <input type="tel" class="form-control" id="cotTelefono" name="telefono"
                                   required pattern="[0-9 +\-]{8,15}" inputmode="tel" autocomplete="tel"
                                   placeholder="Ej: 9999-9999">
                            <div class="invalid-feedback">Use solo números, de 8 a 15 dígitos.</div>
                        </div>

                        <div class="col-md-6">
                            <label for="cotCorreo" class="form-label">Correo electrónico <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="cotCorreo" name="correo"
                                   required maxlength="100" autocomplete="email" placeholder="nombre@empresa.com">
                            <div class="invalid-feedback">Escriba un correo válido.</div>
                        </div>

                        <div class="col-12">
                            <label for="cotServicio" class="form-label">Servicio de interés <span class="text-danger">*</span></label>
                            <select class="form-select" id="cotServicio" name="servicio" required>
                                <option value="" selected disabled>Seleccione una opción...</option>
                                <option>Mantenimiento preventivo</option>
                                <option>Mantenimiento correctivo</option>
                                <option>Diagnóstico de fallas</option>
                                <option>Motores eléctricos</option>
                                <option>Sistemas hidráulicos y neumáticos</option>
                                <option>Lubricación y calibración</option>
                                <option>Otro / no estoy seguro</option>
                            </select>
                            <div class="invalid-feedback">Elija un servicio.</div>
                        </div>

                        <div class="col-12">
                            <label for="cotMensaje" class="form-label">Cuéntenos sobre su maquinaria <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="cotMensaje" name="mensaje" rows="4"
                                      required minlength="10" maxlength="500"
                                      placeholder="Tipo de equipo, marca, qué falla presenta..."></textarea>
                            <div class="d-flex justify-content-between">
                                <div class="invalid-feedback">Escriba al menos 10 caracteres.</div>
                                <small class="text-muted ms-auto" id="cotContador">0/500</small>
                            </div>
                        </div>

                    </div>
                </form>
            </div>

            <div class="modal-footer flex-wrap">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-warning fw-semibold" id="cotEnviarCorreo">
                    <i class="bi bi-envelope-fill me-1"></i>Enviar por correo
                </button>
                <button type="button" class="btn btn-success fw-semibold" id="cotEnviarWhatsapp">
                    <i class="bi bi-whatsapp me-1"></i>Enviar por WhatsApp
                </button>
            </div>

        </div>
    </div>
</div>

@push('styles')
<style>
    .im-whatsapp-flotante {
        position: fixed;
        right: 1.25rem;
        bottom: calc(1.25rem + env(safe-area-inset-bottom, 0px));
        z-index: 1030;
        width: 58px;
        height: 58px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #25d366;
        color: #fff;
        font-size: 1.9rem;
        text-decoration: none;
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.3);
        transition: transform .2s ease;
    }
    .im-whatsapp-flotante:hover { color: #fff; transform: scale(1.08); }

    @media (prefers-reduced-motion: reduce) {
        .im-whatsapp-flotante { transition: none; }
    }
</style>
@endpush

@push('scripts')
<script>
    (function () {
        var modal      = document.getElementById('modalCotizacion');
        var formulario = document.getElementById('formCotizacion');
        if (!modal || !formulario) { return; }

        // Datos de la empresa tomados de config/empresa.php
        var CORREO   = @json(config('empresa.correo'));
        var WHATSAPP = @json(config('empresa.whatsapp'));

        var mensaje  = document.getElementById('cotMensaje');
        var contador = document.getElementById('cotContador');

        // Contador de caracteres del mensaje
        mensaje.addEventListener('input', function () {
            contador.textContent = mensaje.value.length + '/500';
        });

        // Arma el texto con lo que escribió la persona
        function armarMensaje() {
            var d = new FormData(formulario);
            return [
                'SOLICITUD DE COTIZACIÓN',
                '',
                'Nombre: '    + d.get('nombre'),
                'Empresa: '   + (d.get('empresa') || 'No indicada'),
                'Teléfono: '  + d.get('telefono'),
                'Correo: '    + d.get('correo'),
                'Servicio de interés: ' + d.get('servicio'),
                '',
                'Mensaje: '   + d.get('mensaje')
            ].join('\n');
        }

        // Valida y, si todo está bien, abre el correo o WhatsApp
        function enviar(canal) {
            formulario.classList.add('was-validated');   // muestra los avisos rojos/verdes

            if (!formulario.checkValidity()) {
                var primerError = formulario.querySelector(':invalid');
                if (primerError) { primerError.focus(); }
                return;
            }

            var texto = armarMensaje();

            if (canal === 'correo') {
                window.location.href = 'mailto:' + CORREO +
                    '?subject=' + encodeURIComponent('Solicitud de cotización') +
                    '&body='    + encodeURIComponent(texto);
            } else {
                window.open('https://wa.me/' + WHATSAPP + '?text=' + encodeURIComponent(texto), '_blank', 'noopener');
            }
        }

        document.getElementById('cotEnviarCorreo').addEventListener('click', function () { enviar('correo'); });
        document.getElementById('cotEnviarWhatsapp').addEventListener('click', function () { enviar('whatsapp'); });

        // Evita que presione enter dentro de un campo recargue la página
        formulario.addEventListener('submit', function (e) { e.preventDefault(); });

        // Al abrir el foco en el primer campo. Al cerrar lo que hace es limpiar todo.
        modal.addEventListener('shown.bs.modal', function () {
            document.getElementById('cotNombre').focus();
        });
        modal.addEventListener('hidden.bs.modal', function () {
            formulario.reset();
            formulario.classList.remove('was-validated');
            contador.textContent = '0/500';
        });
    })();
</script>
@endpush