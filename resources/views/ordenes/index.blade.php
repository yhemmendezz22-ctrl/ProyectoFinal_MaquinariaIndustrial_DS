@extends('layouts.panel')

@section('title', 'Órdenes de Trabajo')
@section('page_title', 'Órdenes de Trabajo')
@section('page_subtitle', 'Gestión de solicitudes, programación, servicios y estado de mantenimiento.')

@section('page_actions')
  <button type="button" class="btn btn-im-primary" data-bs-toggle="modal" data-bs-target="#modalCrearOrden">
    <i class="bi bi-plus-circle me-1"></i>Nueva Orden
  </button>
@endsection

@push('styles')
<style>
  .modal-dialog-scrollable .modal-body {
    max-height: calc(100vh - 190px);
    overflow-y: auto;
  }
</style>
@endpush

@section('content')
  {{-- Accesos rápidos de estado --}}
  <div class="d-flex flex-wrap gap-2 mb-3">
    <a href="{{ route('ordenes.index') }}" class="btn btn-sm {{ !request('estado') && !request('solo_activas') ? 'btn-dark' : 'btn-outline-dark' }}">
      Todas
    </a>
    <a href="{{ route('ordenes.index', ['estado' => 'Pendiente']) }}" class="btn btn-sm {{ request('estado') === 'Pendiente' ? 'btn-dark' : 'btn-outline-secondary' }}">
      Pendientes
    </a>
    <a href="{{ route('ordenes.index', ['solo_activas' => 1]) }}" class="btn btn-sm {{ request('solo_activas') ? 'btn-dark' : 'btn-outline-secondary' }}">
      Solo activas
    </a>
    <a href="{{ route('ordenes.index', ['estado' => 'En proceso']) }}" class="btn btn-sm {{ request('estado') === 'En proceso' ? 'btn-dark' : 'btn-outline-secondary' }}">
      En proceso
    </a>
    <a href="{{ route('ordenes.index', ['estado' => 'Finalizada']) }}" class="btn btn-sm {{ request('estado') === 'Finalizada' ? 'btn-dark' : 'btn-outline-secondary' }}">
      Finalizadas
    </a>
  </div>

  {{-- Filtros --}}
  <div class="card im-card mb-4">
    <div class="card-body p-3 p-md-4">
      <form method="GET" action="{{ route('ordenes.index') }}" class="row g-3 align-items-end">
        <div class="col-md-3">
          <label for="buscar" class="form-label small fw-semibold">N.º de orden</label>
          <input
            type="text"
            class="form-control"
            id="buscar"
            name="buscar"
            value="{{ request('buscar') }}"
            placeholder="Ej. OT-2026-0001"
          >
        </div>

        <div class="col-md-3">
          <label for="cliente_id" class="form-label small fw-semibold">Cliente</label>
          <select class="form-select" id="cliente_id" name="cliente_id">
            <option value="">Todos los clientes</option>
            @foreach ($clientes as $cliente)
              <option value="{{ $cliente->id }}" {{ (string) request('cliente_id') === (string) $cliente->id ? 'selected' : '' }}>
                {{ $cliente->nombre }}
              </option>
            @endforeach
          </select>
        </div>

        <div class="col-md-2">
          <label for="estado" class="form-label small fw-semibold">Estado</label>
          <select class="form-select" id="estado" name="estado">
            <option value="">Todos</option>
            @foreach ($estados as $est)
              <option value="{{ $est }}" {{ request('estado') === $est ? 'selected' : '' }}>{{ $est }}</option>
            @endforeach
          </select>
        </div>

        <div class="col-md-2">
          <label for="fecha_programada" class="form-label small fw-semibold">Fecha programada</label>
          <input
            type="date"
            class="form-control"
            id="fecha_programada"
            name="fecha_programada"
            value="{{ request('fecha_programada') }}"
          >
        </div>

        <div class="col-md-2">
          <label for="ordenar" class="form-label small fw-semibold">Ordenar por</label>
          <select class="form-select" id="ordenar" name="ordenar">
            <option value="fecha_programada" {{ request('ordenar', 'fecha_programada') === 'fecha_programada' ? 'selected' : '' }}>Fecha programada</option>
            <option value="fecha_solicitud" {{ request('ordenar') === 'fecha_solicitud' ? 'selected' : '' }}>Fecha solicitud</option>
            <option value="presupuesto_total" {{ request('ordenar') === 'presupuesto_total' ? 'selected' : '' }}>Presupuesto</option>
          </select>
        </div>

        <div class="col-md-3">
          <label for="desde" class="form-label small fw-semibold">Solicitud desde</label>
          <input type="date" class="form-control" id="desde" name="desde" value="{{ request('desde') }}">
        </div>

        <div class="col-md-3">
          <label for="hasta" class="form-label small fw-semibold">Solicitud hasta</label>
          <input type="date" class="form-control" id="hasta" name="hasta" value="{{ request('hasta') }}">
        </div>

        <div class="col-md-6 d-flex flex-wrap gap-2">
          <button type="submit" class="btn btn-dark">
            <i class="bi bi-funnel me-1"></i>Filtrar
          </button>
          <a href="{{ route('ordenes.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-x-circle me-1"></i>Limpiar
          </a>
        </div>
      </form>
    </div>
  </div>

  {{-- Tabla de órdenes --}}
  <div class="card im-card">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table im-table table-hover align-middle mb-0">
          <thead>
            <tr>
              <th class="ps-4">Orden</th>
              <th>Cliente / Máquina</th>
              <th>Paquete / Servicios</th>
              <th>Fechas</th>
              <th>Tipo / Total</th>
              <th>Estado</th>
              <th class="text-end pe-4">Acciones</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($ordenes as $orden)
              <tr>
                <td class="ps-4 fw-semibold">
                  <div>{{ $orden->numero_orden }}</div>
                  <div class="small text-muted">#{{ $orden->id }}</div>
                </td>
                <td>
                  <div class="fw-semibold">{{ $orden->cliente->nombre ?? '—' }}</div>
                  <div class="small text-muted">
                    {{ $orden->maquinaria->codigo ?? '' }} {{ $orden->maquinaria->nombre ?? '—' }}
                    @if ($orden->maquinaria)
                      · <a href="{{ route('maquinaria.historial', $orden->maquinaria) }}" class="link-dark text-decoration-underline">Historial</a>
                    @endif
                  </div>
                </td>
                <td>
                  <div class="small fw-semibold">
                    Paquete: {{ $orden->paquete->nombre ?? 'Sin paquete' }}
                  </div>
                  <div class="small text-muted">
                    Servicios: {{ $orden->servicios->count() }}
                  </div>
                </td>
                <td class="small">
                  <div>Sol.: {{ optional($orden->fecha_solicitud)->format('d/m/Y') }}</div>
                  <div>Prog.: {{ optional($orden->fecha_programada)->format('d/m/Y') }}</div>
                  @if ($orden->fecha_finalizacion)
                    <div class="text-success">Fin: {{ $orden->fecha_finalizacion->format('d/m/Y') }}</div>
                  @endif
                </td>
                <td>
                  <div class="small text-muted">{{ $orden->tipo_mantenimiento }}</div>
                  <div class="fw-semibold">L{{ number_format((float) $orden->presupuesto_total, 2) }}</div>
                </td>
                <td>
                  @php
                    $badgeClass = match($orden->estado) {
                      'Finalizada' => 'text-bg-success',
                      'En proceso' => 'text-bg-warning text-dark',
                      'Programada' => 'text-bg-info text-dark',
                      'Cancelada'  => 'text-bg-danger',
                      default      => 'text-bg-secondary',
                    };
                  @endphp
                  <span class="badge {{ $badgeClass }} mb-1 d-inline-block">{{ $orden->estado }}</span>

                  <form method="POST" action="{{ route('ordenes.estado', $orden) }}" class="d-flex gap-1">
                    @csrf
                    @method('PATCH')
                    <select name="estado" class="form-select form-select-sm" aria-label="Cambiar estado de {{ $orden->numero_orden }}">
                      @foreach ($estados as $est)
                        <option value="{{ $est }}" {{ $orden->estado === $est ? 'selected' : '' }}>{{ $est }}</option>
                      @endforeach
                    </select>
                    <button type="submit" class="btn btn-sm btn-outline-dark" title="Guardar estado">
                      <i class="bi bi-check2"></i>
                    </button>
                  </form>
                </td>
                <td class="text-end pe-4">
                  <div class="btn-group btn-group-sm" role="group">
                    <button
                      type="button"
                      class="btn btn-outline-secondary"
                      title="Ver detalle"
                      data-bs-toggle="modal"
                      data-bs-target="#modalVerOrden{{ $orden->id }}"
                    >
                      <i class="bi bi-eye"></i>
                    </button>
                    <button
                      type="button"
                      class="btn btn-outline-dark"
                      title="Editar"
                      data-bs-toggle="modal"
                      data-bs-target="#modalEditarOrden{{ $orden->id }}"
                    >
                      <i class="bi bi-pencil"></i>
                    </button>
                    <button
                      type="button"
                      class="btn btn-outline-danger"
                      title="Eliminar"
                      data-bs-toggle="modal"
                      data-bs-target="#modalEliminarOrden{{ $orden->id }}"
                    >
                      <i class="bi bi-trash"></i>
                    </button>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" class="text-center py-5 text-muted">
                  No hay órdenes de trabajo que coincidan con los filtros actuales.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    @if ($ordenes->hasPages())
      <div class="card-footer bg-white py-3">
        {{ $ordenes->links() }}
      </div>
    @endif
  </div>

  {{-- Modales por orden --}}
  @foreach ($ordenes as $orden)
    {{-- Modal Ver --}}
    <div class="modal fade" id="modalVerOrden{{ $orden->id }}" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title fw-bold">
              <i class="bi bi-clipboard-check me-2"></i>Detalle de Orden — {{ $orden->numero_orden }}
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
          </div>
          <div class="modal-body">
            <dl class="row mb-0">
              <dt class="col-sm-4 text-muted">Cliente</dt>
              <dd class="col-sm-8 fw-semibold">{{ $orden->cliente->nombre ?? '—' }}</dd>

              <dt class="col-sm-4 text-muted">Maquinaria</dt>
              <dd class="col-sm-8">{{ $orden->maquinaria->codigo ?? '' }} {{ $orden->maquinaria->nombre ?? '—' }}</dd>

              <dt class="col-sm-4 text-muted">Paquete contratado</dt>
              <dd class="col-sm-8">{{ $orden->paquete->nombre ?? 'Ninguno (servicios directos)' }}</dd>

              <dt class="col-sm-4 text-muted">Servicios incluidos</dt>
              <dd class="col-sm-8">
                @if ($orden->servicios->isNotEmpty())
                  <ul class="mb-0 ps-3">
                    @foreach ($orden->servicios as $srv)
                      <li>{{ $srv->nombre }}</li>
                    @endforeach
                  </ul>
                @else
                  <span class="text-muted">Sin servicios adicionales asignados</span>
                @endif
              </dd>

              <dt class="col-sm-4 text-muted">Fecha solicitud / programada</dt>
              <dd class="col-sm-8">
                {{ optional($orden->fecha_solicitud)->format('d/m/Y') }} / {{ optional($orden->fecha_programada)->format('d/m/Y') }}
              </dd>

              <dt class="col-sm-4 text-muted">Fecha finalización</dt>
              <dd class="col-sm-8">{{ optional($orden->fecha_finalizacion)->format('d/m/Y') ?? 'Pendiente' }}</dd>

              <dt class="col-sm-4 text-muted">Tipo de mantenimiento</dt>
              <dd class="col-sm-8">{{ $orden->tipo_mantenimiento }}</dd>

              <dt class="col-sm-4 text-muted">Presupuesto total</dt>
              <dd class="col-sm-8 fw-semibold">L{{ number_format((float) $orden->presupuesto_total, 2) }}</dd>

              <dt class="col-sm-4 text-muted">Estado</dt>
              <dd class="col-sm-8">{{ $orden->estado }}</dd>

              <dt class="col-sm-4 text-muted">Descripción del problema</dt>
              <dd class="col-sm-8">{{ $orden->descripcion_problema }}</dd>

              <dt class="col-sm-4 text-muted">Diagnóstico</dt>
              <dd class="col-sm-8">{{ $orden->diagnostico ?? 'Sin diagnóstico registrado' }}</dd>
            </dl>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
          </div>
        </div>
      </div>
    </div>

    {{-- Modal Editar --}}
    <div class="modal fade" id="modalEditarOrden{{ $orden->id }}" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
          <form method="POST" action="{{ route('ordenes.update', $orden) }}" class="js-orden-form">
            @csrf
            @method('PUT')

            <div class="modal-header">
              <h5 class="modal-title fw-bold">
                <i class="bi bi-pencil-square me-2"></i>Editar Orden — {{ $orden->numero_orden }}
              </h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>

            <div class="modal-body">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label fw-semibold">Cliente *</label>
                  <select name="cliente_id" class="form-select js-cliente-select" required>
                    @foreach ($clientes as $cliente)
                      <option value="{{ $cliente->id }}" {{ (string) old('cliente_id', $orden->cliente_id) === (string) $cliente->id ? 'selected' : '' }}>
                        {{ $cliente->nombre }}
                      </option>
                    @endforeach
                  </select>
                </div>

                <div class="col-md-6">
                  <label class="form-label fw-semibold">Maquinaria (del cliente) *</label>
                  <select name="maquinaria_id" class="form-select js-maquinaria-select" data-selected="{{ old('maquinaria_id', $orden->maquinaria_id) }}" required>
                    @foreach ($maquinarias as $maq)
                      <option value="{{ $maq->id }}" data-cliente="{{ $maq->cliente_id }}" {{ (string) old('maquinaria_id', $orden->maquinaria_id) === (string) $maq->id ? 'selected' : '' }}>
                        {{ $maq->codigo }} — {{ $maq->nombre }}
                      </option>
                    @endforeach
                  </select>
                </div>

                <div class="col-md-6">
                  <label class="form-label fw-semibold">Paquete (opcional)</label>
                  <select name="paquete_id" class="form-select">
                    <option value="">Sin paquete</option>
                    @foreach ($paquetes as $paq)
                      <option value="{{ $paq->id }}" {{ (string) old('paquete_id', $orden->paquete_id) === (string) $paq->id ? 'selected' : '' }}>
                        {{ $paq->nombre }}
                      </option>
                    @endforeach
                  </select>
                </div>

                <div class="col-md-6">
                  <label class="form-label fw-semibold">Tipo de mantenimiento *</label>
                  <input type="text" name="tipo_mantenimiento" class="form-control" value="{{ old('tipo_mantenimiento', $orden->tipo_mantenimiento) }}" required>
                </div>

                <div class="col-md-4">
                  <label class="form-label fw-semibold">Fecha solicitud *</label>
                  <input type="date" name="fecha_solicitud" class="form-control" value="{{ old('fecha_solicitud', optional($orden->fecha_solicitud)->format('Y-m-d')) }}" required>
                </div>

                <div class="col-md-4">
                  <label class="form-label fw-semibold">Fecha programada *</label>
                  <input type="date" name="fecha_programada" class="form-control" value="{{ old('fecha_programada', optional($orden->fecha_programada)->format('Y-m-d')) }}" required>
                </div>

                <div class="col-md-4">
                  <label class="form-label fw-semibold">Fecha finalización</label>
                  <input type="date" name="fecha_finalizacion" class="form-control" value="{{ old('fecha_finalizacion', optional($orden->fecha_finalizacion)->format('Y-m-d')) }}">
                </div>

                <div class="col-md-6">
                  <label class="form-label fw-semibold">Presupuesto total *</label>
                  <input type="number" step="0.01" min="0" name="presupuesto_total" class="form-control" value="{{ old('presupuesto_total', $orden->presupuesto_total) }}" required>
                </div>

                <div class="col-md-6">
                  <label class="form-label fw-semibold">Estado *</label>
                  <select name="estado" class="form-select" required>
                    @foreach ($estados as $est)
                      <option value="{{ $est }}" {{ old('estado', $orden->estado) === $est ? 'selected' : '' }}>{{ $est }}</option>
                    @endforeach
                  </select>
                </div>

                <div class="col-12">
                  <label class="form-label fw-semibold">Servicios contratados (pueden ir sin paquete)</label>
                  @php
                    $seleccionados = collect(old('servicios', $orden->servicios->pluck('id')->all()))->map(fn($v) => (int) $v)->all();
                  @endphp
                  <div class="row g-2 border rounded p-2">
                    @foreach ($servicios as $srv)
                      <div class="col-md-6">
                        <div class="form-check">
                          <input
                            class="form-check-input"
                            type="checkbox"
                            name="servicios[]"
                            value="{{ $srv->id }}"
                            id="edit_srv_{{ $orden->id }}_{{ $srv->id }}"
                            {{ in_array((int) $srv->id, $seleccionados, true) ? 'checked' : '' }}
                          >
                          <label class="form-check-label small" for="edit_srv_{{ $orden->id }}_{{ $srv->id }}">
                            {{ $srv->nombre }}
                          </label>
                        </div>
                      </div>
                    @endforeach
                  </div>
                </div>

                <div class="col-12">
                  <label class="form-label fw-semibold">Descripción del problema *</label>
                  <textarea name="descripcion_problema" rows="2" class="form-control" required>{{ old('descripcion_problema', $orden->descripcion_problema) }}</textarea>
                </div>

                <div class="col-12">
                  <label class="form-label fw-semibold">Diagnóstico</label>
                  <textarea name="diagnostico" rows="2" class="form-control">{{ old('diagnostico', $orden->diagnostico) }}</textarea>
                </div>
              </div>
            </div>

            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
              <button type="submit" class="btn btn-im-primary">Guardar cambios</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    {{-- Modal Eliminar --}}
    <div class="modal fade" id="modalEliminarOrden{{ $orden->id }}" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <form method="POST" action="{{ route('ordenes.destroy', $orden->id) }}">
            @csrf
            @method('DELETE')

            <div class="modal-header">
              <h5 class="modal-title fw-bold text-danger">
                <i class="bi bi-exclamation-triangle me-2"></i>Confirmar eliminación
              </h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>

            <div class="modal-body">
              ¿Seguro que deseas eliminar la orden <strong>{{ $orden->numero_orden }}</strong>?
            </div>

            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
              <button type="submit" class="btn btn-danger">Eliminar</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  @endforeach

  {{-- Modal Crear --}}
  <div class="modal fade" id="modalCrearOrden" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content">
        <form method="POST" action="{{ route('ordenes.store') }}" class="js-orden-form">
          @csrf

          <div class="modal-header">
            <h5 class="modal-title fw-bold">
              <i class="bi bi-plus-circle me-2"></i>Registrar Nueva Orden de Trabajo
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
          </div>

          <div class="modal-body">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label fw-semibold">Cliente *</label>
                <select name="cliente_id" class="form-select js-cliente-select" required>
                  <option value="">Seleccione un cliente...</option>
                  @foreach ($clientes as $cliente)
                    <option value="{{ $cliente->id }}" {{ (string) old('cliente_id', request('cliente_id')) === (string) $cliente->id ? 'selected' : '' }}>
                      {{ $cliente->nombre }}
                    </option>
                  @endforeach
                </select>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold">Maquinaria (del cliente) *</label>
                <select name="maquinaria_id" class="form-select js-maquinaria-select" data-selected="{{ old('maquinaria_id') }}" required>
                  <option value="">Seleccione primero un cliente...</option>
                  @foreach ($maquinarias as $maq)
                    <option value="{{ $maq->id }}" data-cliente="{{ $maq->cliente_id }}">
                      {{ $maq->codigo }} — {{ $maq->nombre }}
                    </option>
                  @endforeach
                </select>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold">Paquete (opcional)</label>
                <select name="paquete_id" class="form-select">
                  <option value="">Sin paquete</option>
                  @foreach ($paquetes as $paq)
                    <option value="{{ $paq->id }}" {{ (string) old('paquete_id') === (string) $paq->id ? 'selected' : '' }}>
                      {{ $paq->nombre }}
                    </option>
                  @endforeach
                </select>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold">Tipo de mantenimiento *</label>
                <input type="text" name="tipo_mantenimiento" class="form-control" value="{{ old('tipo_mantenimiento', 'Preventivo') }}" required>
              </div>

              <div class="col-md-4">
                <label class="form-label fw-semibold">Fecha solicitud *</label>
                <input type="date" name="fecha_solicitud" class="form-control" value="{{ old('fecha_solicitud', date('Y-m-d')) }}" required>
              </div>

              <div class="col-md-4">
                <label class="form-label fw-semibold">Fecha programada *</label>
                <input type="date" name="fecha_programada" class="form-control" value="{{ old('fecha_programada', date('Y-m-d')) }}" required>
              </div>

              <div class="col-md-4">
                <label class="form-label fw-semibold">Fecha finalización</label>
                <input type="date" name="fecha_finalizacion" class="form-control" value="{{ old('fecha_finalizacion') }}">
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold">Presupuesto total *</label>
                <input type="number" step="0.01" min="0" name="presupuesto_total" class="form-control" value="{{ old('presupuesto_total', '0.00') }}" required>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold">Estado *</label>
                <select name="estado" class="form-select" required>
                  @foreach ($estados as $est)
                    <option value="{{ $est }}" {{ old('estado', 'Pendiente') === $est ? 'selected' : '' }}>{{ $est }}</option>
                  @endforeach
                </select>
              </div>

              <div class="col-12">
                <label class="form-label fw-semibold">Servicios contratados (pueden ir sin paquete)</label>
                @php
                  $seleccionadosCrear = collect(old('servicios', []))->map(fn($v) => (int) $v)->all();
                @endphp
                <div class="row g-2 border rounded p-2">
                  @foreach ($servicios as $srv)
                    <div class="col-md-6">
                      <div class="form-check">
                        <input
                          class="form-check-input"
                          type="checkbox"
                          name="servicios[]"
                          value="{{ $srv->id }}"
                          id="crear_srv_{{ $srv->id }}"
                          {{ in_array((int) $srv->id, $seleccionadosCrear, true) ? 'checked' : '' }}
                        >
                        <label class="form-check-label small" for="crear_srv_{{ $srv->id }}">
                          {{ $srv->nombre }}
                        </label>
                      </div>
                    </div>
                  @endforeach
                </div>
              </div>

              <div class="col-12">
                <label class="form-label fw-semibold">Descripción del problema *</label>
                <textarea name="descripcion_problema" rows="2" class="form-control" required>{{ old('descripcion_problema') }}</textarea>
              </div>

              <div class="col-12">
                <label class="form-label fw-semibold">Diagnóstico</label>
                <textarea name="diagnostico" rows="2" class="form-control">{{ old('diagnostico') }}</textarea>
              </div>
            </div>
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-im-primary">Guardar orden</button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.js-orden-form').forEach(function (form) {
      const clienteSelect = form.querySelector('.js-cliente-select');
      const maqSelect = form.querySelector('.js-maquinaria-select');
      if (!clienteSelect || !maqSelect) return;

      const allOptions = Array.from(maqSelect.querySelectorAll('option')).map(function (opt) {
        return {
          value: opt.value,
          text: opt.textContent,
          clienteId: opt.dataset.cliente || ''
        };
      });

      const initialSelected = maqSelect.dataset.selected || maqSelect.value;

      function filtrarMaquinas(selectedValue) {
        const cid = clienteSelect.value;
        maqSelect.innerHTML = '';

        const placeholder = document.createElement('option');
        placeholder.value = '';
        placeholder.textContent = cid ? 'Seleccione una máquina del cliente...' : 'Seleccione primero un cliente...';
        maqSelect.appendChild(placeholder);

        allOptions.forEach(function (item) {
          if (!item.value) return;
          if (cid && String(item.clienteId) === String(cid)) {
            const option = document.createElement('option');
            option.value = item.value;
            option.textContent = item.text;
            option.dataset.cliente = item.clienteId;
            if (selectedValue && String(selectedValue) === String(item.value)) {
              option.selected = true;
            }
            maqSelect.appendChild(option);
          }
        });
      }

      filtrarMaquinas(initialSelected);
      clienteSelect.addEventListener('change', function () {
        filtrarMaquinas('');
      });
    });
  });
</script>
@endpush