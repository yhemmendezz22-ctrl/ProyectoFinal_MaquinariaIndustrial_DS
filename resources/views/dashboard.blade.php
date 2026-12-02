@extends('layouts.panel')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Resumen general del sistema.')

@section('content')
  <div class="row g-4">
    <div class="col-lg-8">
      <div class="card im-card">
        <div class="card-body p-4">
          <span class="badge text-bg-warning text-dark mb-2">Sesión activa</span>
          <h2 class="h4 fw-bold mb-2">Hola, {{ Auth::user()->name }}</h2>
          <p class="text-muted mb-4">
            Desde aquí puedes gestionar tu cuenta y acceder a los módulos cuando estén listos.
          </p>

          <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('profile.edit') }}" class="btn btn-outline-dark">
              <i class="bi bi-person-gear me-1"></i>Mi perfil
            </a>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="card im-card">
        <div class="card-body p-4">
          <h3 class="h6 text-uppercase fw-bold text-muted mb-3">Cuenta</h3>
          <div class="mb-2">
            <div class="small text-muted">Usuario</div>
            <div class="fw-semibold">{{ Auth::user()->name }}</div>
          </div>
          <div>
            <div class="small text-muted">Correo</div>
            <div class="fw-semibold">{{ Auth::user()->email }}</div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection