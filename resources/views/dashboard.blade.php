@extends('layouts.panel')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Resumen general calculado directamente desde la base de datos.')

@php

    $labelsOrdenes  = $ordenesPorMes->pluck('mes')->values();
    $datosOrdenes   = $ordenesPorMes->pluck('total')->values();

    $labelsIngresos = $ingresosPorMes->pluck('mes')->values();
    $datosIngresos  = $ingresosPorMes->pluck('total')->map(fn ($v) => (float) $v)->values();

    $labelsEstado   = $ordenesPorEstado->pluck('estado')->values();
    $datosEstado    = $ordenesPorEstado->pluck('total')->values();

    $badge = ['Pendiente' => 'warning', 'En proceso' => 'primary', 'Finalizada' => 'success', 'Cancelada' => 'danger'];
    $hex   = ['Pendiente' => '#ffc107', 'En proceso' => '#0d6efd', 'Finalizada' => '#198754', 'Cancelada' => '#dc3545'];
    $coloresEstado = $ordenesPorEstado->pluck('estado')->map(fn ($e) => $hex[$e] ?? '#6c757d')->values();

    // Las 8 tarjetas
    $tarjetas = [
        ['icono' => 'bi-people-fill',        'texto' => 'Total de clientes',      'valor' => $totalClientes],
        ['icono' => 'bi-clipboard-check',    'texto' => 'Órdenes de trabajo',     'valor' => $totalOrdenes],
        ['icono' => 'bi-hourglass-split',    'texto' => 'Órdenes pendientes',     'valor' => $ordenesPendientes],
        ['icono' => 'bi-gear-wide-connected','texto' => 'Órdenes en proceso',     'valor' => $ordenesEnProceso],
        ['icono' => 'bi-cash-coin',          'texto' => 'Ingresos registrados',   'valor' => 'L ' . number_format($ingresos, 2)],
        ['icono' => 'bi-wallet2',            'texto' => 'Saldo pendiente',        'valor' => 'L ' . number_format($saldoPendiente, 2)],
        ['icono' => 'bi-tools',              'texto' => 'Servicios activos',      'valor' => $serviciosActivos],
        ['icono' => 'bi-cpu',                'texto' => 'Maquinaria operativa',   'valor' => $maquinariaOperativa],
    ];
@endphp

@section('content')

  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
      <span class="badge text-bg-warning text-dark me-2">Sesión activa</span>
      <span class="fw-semibold">Hola, {{ Auth::user()->name }}</span>
    </div>
    <a href="{{ route('profile.edit') }}" class="btn btn-outline-dark btn-sm">
      <i class="bi bi-person-gear me-1"></i>Mi perfil
    </a>
  </div>

    {{-- Las tarjetas --}}
  <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-3 mb-4">
    @foreach ($tarjetas as $t)
      <div class="col">
        <div class="card im-card h-100">
          <div class="card-body d-flex align-items-center gap-3">
            <span class="fs-1 text-warning lh-1"><i class="bi {{ $t['icono'] }}"></i></span>
            <div>
              <div class="text-muted small">{{ $t['texto'] }}</div>
              <div class="fs-4 fw-bold">{{ $t['valor'] }}</div>
            </div>
          </div>
        </div>
      </div>
    @endforeach
  </div>

    {{-- los graficos --}}
  <div class="row g-3 mb-4">
    <div class="col-lg-6">
      <div class="card im-card h-100">
        <div class="card-body">
          <h2 class="h6 fw-bold mb-3">Órdenes de trabajo por mes</h2>
          @if ($ordenesPorMes->isEmpty())
            <p class="text-muted mb-0">Aún no hay órdenes registradas.</p>
          @else
            <canvas id="graficoOrdenesMes" height="140"></canvas>
          @endif
        </div>
      </div>
    </div>

    <div class="col-lg-6">
      <div class="card im-card h-100">
        <div class="card-body">
          <h2 class="h6 fw-bold mb-3">Ingresos por mes (L)</h2>
          @if ($ingresosPorMes->isEmpty())
            <p class="text-muted mb-0">Aún no hay pagos registrados.</p>
          @else
            <canvas id="graficoIngresosMes" height="140"></canvas>
          @endif
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="card im-card h-100">
        <div class="card-body">
          <h2 class="h6 fw-bold mb-3">Órdenes por estado</h2>
          @if ($ordenesPorEstado->isEmpty())
            <p class="text-muted mb-0">Aún no hay órdenes registradas.</p>
          @else
            <canvas id="graficoEstados"></canvas>
          @endif
        </div>
      </div>
    </div>

    {{-- top 5 clientes --}}
    <div class="col-lg-4">
      <div class="card im-card h-100">
        <div class="card-body">
          <h2 class="h6 fw-bold mb-3">Top 5 clientes con más órdenes</h2>
          <ul class="list-group list-group-flush">
            @forelse ($topClientes as $cliente)
              <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                <span>{{ $cliente->nombre }}</span>
                <span class="badge rounded-pill text-bg-warning">{{ $cliente->ordenes_trabajo_count }}</span>
              </li>
            @empty
              <li class="list-group-item px-0 text-muted">Sin datos todavía.</li>
            @endforelse
          </ul>
        </div>
      </div>
    </div>

    {{-- servicios mas contratados --}}
    <div class="col-lg-4">
      <div class="card im-card h-100">
        <div class="card-body">
          <h2 class="h6 fw-bold mb-3">Servicios más contratados</h2>
          <ul class="list-group list-group-flush">
            @forelse ($serviciosTop as $servicio)
              <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                <span>{{ $servicio->nombre }}</span>
                <span class="badge rounded-pill text-bg-dark">{{ $servicio->ordenes_trabajo_count }}</span>
              </li>
            @empty
              <li class="list-group-item px-0 text-muted">Sin datos todavía.</li>
            @endforelse
          </ul>
        </div>
      </div>
    </div>
  </div>

    {{-- las ultimas 5 --}}
  <div class="card im-card">
    <div class="card-body pb-0">
      <h2 class="h6 fw-bold mb-3">Últimas 5 órdenes de trabajo</h2>
    </div>
    <div class="table-responsive">
      <table class="table table-hover im-table mb-0">
        <thead>
          <tr>
            <th>N.º orden</th>
            <th>Cliente</th>
            <th>Maquinaria</th>
            <th>Solicitud</th>
            <th>Estado</th>
            <th class="text-end">Presupuesto</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($ultimasOrdenes as $orden)
            <tr>
              <td class="fw-semibold">{{ $orden->numero_orden }}</td>
              <td>{{ $orden->cliente?->nombre ?? '—' }}</td>
              <td>{{ $orden->maquinaria?->nombre ?? '—' }}</td>
              <td>{{ $orden->fecha_solicitud?->format('d/m/Y') ?? '—' }}</td>
              <td>
                <span class="badge text-bg-{{ $badge[$orden->estado] ?? 'secondary' }}">{{ $orden->estado }}</span>
              </td>
              <td class="text-end">L {{ number_format((float) $orden->presupuesto_total, 2) }}</td>
            </tr>
          @empty
            <tr><td colspan="6" class="text-center py-4 text-muted">Aún no hay órdenes registradas.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection

@push('scripts')
  <script src="{{ asset('vendor/chart.js/chart.umd.js') }}"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {

      // Órdenes por mes en barras
      const ordenesMes = document.getElementById('graficoOrdenesMes');
      if (ordenesMes) {
        new Chart(ordenesMes, {
          type: 'bar',
          data: {
            labels: @json($labelsOrdenes),
            datasets: [{ label: 'Órdenes', data: @json($datosOrdenes), backgroundColor: '#ffc107' }]
          },
          options: { responsive: true, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
        });
      }

      // Ingresos por mes lineal
      const ingresosMes = document.getElementById('graficoIngresosMes');
      if (ingresosMes) {
        new Chart(ingresosMes, {
          type: 'line',
          data: {
            labels: @json($labelsIngresos),
            datasets: [{ label: 'Ingresos (L)', data: @json($datosIngresos),
                         borderColor: '#1f2937', backgroundColor: 'rgba(255,193,7,.35)', fill: true, tension: .3 }]
          },
          options: { responsive: true, scales: { y: { beginAtZero: true } } }
        });
      }

      // Órdenes por estado estilo dona
      const estados = document.getElementById('graficoEstados');
      if (estados) {
        new Chart(estados, {
          type: 'doughnut',
          data: {
            labels: @json($labelsEstado),
            datasets: [{ data: @json($datosEstado), backgroundColor: @json($coloresEstado) }]
          },
          options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
        });
      }
    });
  </script>
@endpush