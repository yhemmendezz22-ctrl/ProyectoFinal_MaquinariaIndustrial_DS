{{-- Franja superior: solo se ve en pantallas grandes (d-none d-lg-block) --}}
<div class="im-topbar d-none d-lg-block">
    <div class="container d-flex justify-content-between align-items-center py-1">
        <div class="d-flex align-items-center gap-4">
            <span>
                <i class="bi bi-telephone-fill text-warning me-1"></i>{{ config('empresa.telefono') }}
            </span>
            <a href="mailto:{{ config('empresa.correo') }}">
                <i class="bi bi-envelope-fill text-warning me-1"></i>{{ config('empresa.correo') }}
            </a>
        </div>
        <span>
            <i class="bi bi-clock-fill text-warning me-1"></i>{{ config('empresa.horario') }}
        </span>
    </div>
</div>