@extends('layouts.panel')

@section('title', 'Historial de Máquina')
@section('page_title', 'Historial de Mantenimiento')
@section('page_subtitle', ($maquinaria->codigo ?? '') . ' — ' . ($maquinaria->nombre ?? '') . ' (' . ($maquinaria->cliente->nombre ?? '') . ')')

@section('page_actions')
  <a href="{{ route('ordenes.index') }}" class="btn btn-outline-dark">
    <i class="bi bi-arrow-left me-1"></i>Volver a Órdenes
  </a>
@endsection

@section('content')
  <div class="card im-card">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table im-table table-hover align-middle mb-0">
          <thead>
            <tr>
              <th class="ps-4">N.º Orden</th>
              <th>Solicitud</th>
              <th>Programada</th>
              <th>Finalización</th>
              <th>Tipo</th>
              <th>Paquete / Servicios</th>
              <th>Estado</th>
              <th class="text-end pe-4">Presupuesto</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($ordenes as $orden)
              <tr>
                <td class="ps-4 fw-semibold">{{ $orden->numero_orden }}</td>
                <td>{{ optional($orden->fecha_solicitud)->format('d/m/Y') }}</td>
                <td>{{ optional($orden->fecha_programada)->format('d/m/Y') }}</td>
                <td>{{ optional($orden->fecha_finalizacion)->format('d/m/Y') ?? '—' }}</td>
                <td>{{ $orden->tipo_mantenimiento }}</td>
                <td class="small">
                  <div><strong>Paquete:</strong> {{ $orden->paquete->nombre ?? 'Ninguno' }}</div>
                  <div><strong>Servicios:</strong> {{ $orden->servicios->pluck('nombre')->implode(', ') ?: 'Ninguno' }}</div>
                </td>
                <td><span class="badge text-bg-secondary">{{ $orden->estado }}</span></td>
                <td class="text-end pe-4 fw-semibold">L{{ number_format((float) $orden->presupuesto_total, 2) }}</td>
              </tr>
            @empty
              <tr>
                <td colspan="8" class="text-center py-5 text-muted">
                  Esta máquina aún no tiene órdenes de trabajo registradas.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
@endsection