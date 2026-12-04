@extends('layouts.panel')

@section('title', 'Paquetes de Mantenimiento')
@section('page_title', 'Paquetes de Mantenimiento')
@section('page_subtitle', 'Administración de paquetes comerciales y servicios incluidos.')

@section('page_actions')
  <button type="button" class="btn btn-im-primary" data-bs-toggle="modal" data-bs-target="#modalCrearPaquete">
    <i class="bi bi-plus-circle me-1"></i>Nuevo Paquete
  </button>
@endsection

@section('content')
  {{-- Filtros --}}
  <div class="card im-card mb-4">
    <div class="card-body p-3 p-md-4">
      <form method="GET" action="{{ route('paquetes.index') }}" class="row g-3 align-items-end">
        <div class="col-md-5">
          <label for="buscar" class="form-label small fw-semibold">Buscar paquete</label>
          <input
            type="text"
            class="form-control"
            id="buscar"
            name="buscar"
            value="{{ request('buscar') }}"
            placeholder="Nombre o descripción del paquete..."
          >
        </div>

        <div class="col-md-3">
          <label for="estado" class="form-label small fw-semibold">Estado</label>
          <select class="form-select" id="estado" name="estado">
            <option value="">Todos</option>
            <option value="Activo" {{ request('estado') === 'Activo' ? 'selected' : '' }}>Activo</option>
            <option value="Inactivo" {{ request('estado') === 'Inactivo' ? 'selected' : '' }}>Inactivo</option>
          </select>
        </div>

        <div class="col-md-4 d-flex flex-wrap gap-2">
          <button type="submit" class="btn btn-dark">
            <i class="bi bi-funnel me-1"></i>Filtrar
          </button>
          <a href="{{ route('paquetes.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-x-circle me-1"></i>Limpiar
          </a>
        </div>
      </form>
    </div>
  </div>

  {{-- Tabla de paquetes --}}
  <div class="card im-card">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table im-table table-hover align-middle mb-0">
          <thead>
            <tr>
              <th class="ps-4">Paquete</th>
              <th>Descripción</th>
              <th>Servicios incluidos</th>
              <th>Duración</th>
              <th>Precio</th>
              <th>Estado</th>
              <th class="text-end pe-4">Acciones</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($paquetes as $paquete)
              <tr>
                <td class="ps-4 fw-semibold">{{ $paquete->nombre }}</td>
                <td class="small text-muted" style="max-width: 280px;">
                  {{ \Illuminate\Support\Str::limit($paquete->descripcion, 80) }}
                </td>
                <td>
                  <span class="badge text-bg-dark">{{ $paquete->servicios->count() }} servicio(s)</span>
                </td>
                <td>{{ $paquete->duracion }} h / días</td>
                <td class="fw-semibold">${{ number_format((float) $paquete->precio, 2) }}</td>
                <td>
                  @if ($paquete->estado === 'Activo')
                    <span class="badge text-bg-success">Activo</span>
                  @else
                    <span class="badge text-bg-secondary">Inactivo</span>
                  @endif
                </td>
                <td class="text-end pe-4">
                  <div class="btn-group btn-group-sm" role="group">
                    <button
                      type="button"
                      class="btn btn-outline-secondary"
                      title="Ver detalle"
                      data-bs-toggle="modal"
                      data-bs-target="#modalVerPaquete{{ $paquete->id }}"
                    >
                      <i class="bi bi-eye"></i>
                    </button>
                    <button
                      type="button"
                      class="btn btn-outline-dark"
                      title="Editar"
                      data-bs-toggle="modal"
                      data-bs-target="#modalEditarPaquete{{ $paquete->id }}"
                    >
                      <i class="bi bi-pencil"></i>
                    </button>
                    <button
                      type="button"
                      class="btn btn-outline-danger"
                      title="Eliminar"
                      data-bs-toggle="modal"
                      data-bs-target="#modalEliminarPaquete{{ $paquete->id }}"
                    >
                      <i class="bi bi-trash"></i>
                    </button>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" class="text-center py-5 text-muted">
                  No se encontraron paquetes de mantenimiento registrados.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    @if ($paquetes->hasPages())
      <div class="card-footer bg-white py-3">
        {{ $paquetes->links('pagination::bootstrap-5') }}
      </div>
    @endif
  </div>

  {{-- Modales por paquete --}}
  @foreach ($paquetes as $paquete)
    {{-- Modal Ver --}}
    <div class="modal fade" id="modalVerPaquete{{ $paquete->id }}" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title fw-bold">
              <i class="bi bi-box-seam me-2"></i>{{ $paquete->nombre }}
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
          </div>
          <div class="modal-body">
            <dl class="row mb-0">
              <dt class="col-sm-4 text-muted">Nombre</dt>
              <dd class="col-sm-8 fw-semibold">{{ $paquete->nombre }}</dd>

              <dt class="col-sm-4 text-muted">Descripción</dt>
              <dd class="col-sm-8">{{ $paquete->descripcion }}</dd>

              <dt class="col-sm-4 text-muted">Precio</dt>
              <dd class="col-sm-8 fw-semibold">L{{ number_format((float) $paquete->precio, 2) }}</dd>

              <dt class="col-sm-4 text-muted">Duración</dt>
              <dd class="col-sm-8">{{ $paquete->duracion }}</dd>

              <dt class="col-sm-4 text-muted">Estado</dt>
              <dd class="col-sm-8">{{ $paquete->estado }}</dd>

              <dt class="col-sm-4 text-muted">Servicios incluidos</dt>
              <dd class="col-sm-8">
                @if ($paquete->servicios->isNotEmpty())
                  <ul class="mb-0 ps-3">
                    @foreach ($paquete->servicios as $srv)
                      <li>{{ $srv->nombre }}</li>
                    @endforeach
                  </ul>
                @else
                  <span class="text-muted">Sin servicios asignados</span>
                @endif
              </dd>
            </dl>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
          </div>
        </div>
      </div>
    </div>

    {{-- Modal Editar --}}
    <div class="modal fade" id="modalEditarPaquete{{ $paquete->id }}" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
          <form method="POST" action="{{ route('paquetes.update', $paquete) }}">
            @csrf
            @method('PUT')

            <div class="modal-header">
              <h5 class="modal-title fw-bold">
                <i class="bi bi-pencil-square me-2"></i>Editar Paquete
              </h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>

            <div class="modal-body">
              <div class="row g-3">
                <div class="col-md-12">
                  <label class="form-label fw-semibold">Nombre del paquete *</label>
                  <input type="text" name="nombre" class="form-control" list="listaNombresPaquetes" value="{{ old('nombre', $paquete->nombre) }}" required>
                </div>

                <div class="col-md-4">
                  <label class="form-label fw-semibold">Precio (L) *</label>
                  <input type="number" step="0.01" min="0" name="precio" class="form-control" value="{{ old('precio', $paquete->precio) }}" required>
                </div>

                <div class="col-md-4">
                  <label class="form-label fw-semibold">Duración *</label>
                  <input type="number" min="1" name="duracion" class="form-control" value="{{ old('duracion', $paquete->duracion) }}" required>
                </div>

                <div class="col-md-4">
                  <label class="form-label fw-semibold">Estado *</label>
                  <select name="estado" class="form-select" required>
                    <option value="Activo" {{ old('estado', $paquete->estado) === 'Activo' ? 'selected' : '' }}>Activo</option>
                    <option value="Inactivo" {{ old('estado', $paquete->estado) === 'Inactivo' ? 'selected' : '' }}>Inactivo</option>
                  </select>
                </div>

                <div class="col-12">
                  <label class="form-label fw-semibold">Descripción *</label>
                  <textarea name="descripcion" rows="3" class="form-control" required>{{ old('descripcion', $paquete->descripcion) }}</textarea>
                </div>

                <div class="col-12">
                  <label class="form-label fw-semibold">Servicios de mantenimiento incluidos *</label>
                  @php
                    $serviciosMarcados = collect(old('servicios', $paquete->servicios->pluck('id')->all()))
                      ->map(fn($id) => (int) $id)
                      ->all();
                  @endphp
                  <div class="row g-2 border rounded p-2">
                    @forelse ($servicios as $srv)
                      <div class="col-md-6">
                        <div class="form-check">
                          <input
                            class="form-check-input"
                            type="checkbox"
                            name="servicios[]"
                            value="{{ $srv->id }}"
                            id="edit_paq_{{ $paquete->id }}_srv_{{ $srv->id }}"
                            {{ in_array((int) $srv->id, $serviciosMarcados, true) ? 'checked' : '' }}
                          >
                          <label class="form-check-label small" for="edit_paq_{{ $paquete->id }}_srv_{{ $srv->id }}">
                            {{ $srv->nombre }}
                          </label>
                        </div>
                      </div>
                    @empty
                      <div class="col-12 text-muted small">
                        No hay servicios activos registrados aún.
                      </div>
                    @endforelse
                  </div>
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
    <div class="modal fade" id="modalEliminarPaquete{{ $paquete->id }}" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <form method="POST" action="{{ route('paquetes.destroy', $paquete->id) }}">
            @csrf
            @method('DELETE')

            <div class="modal-header">
              <h5 class="modal-title fw-bold text-danger">
                <i class="bi bi-exclamation-triangle me-2"></i>Confirmar eliminación
              </h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>

            <div class="modal-body">
              ¿Seguro que deseas eliminar el paquete <strong>{{ $paquete->nombre }}</strong>?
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
  <div class="modal fade" id="modalCrearPaquete" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content">
        <form method="POST" action="{{ route('paquetes.store') }}">
          @csrf

          <div class="modal-header">
            <h5 class="modal-title fw-bold">
              <i class="bi bi-plus-circle me-2"></i>Registrar Nuevo Paquete
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
          </div>

          <div class="modal-body">
            <div class="row g-3">
              <div class="col-md-12">
                <label class="form-label fw-semibold">Nombre del paquete *</label>
                <input
                  type="text"
                  name="nombre"
                  class="form-control"
                  list="listaNombresPaquetes"
                  value="{{ old('nombre') }}"
                  placeholder="Ej. Paquete de mantenimiento preventivo básico"
                  required
                >
              </div>

              <div class="col-md-4">
                <label class="form-label fw-semibold">Precio *</label>
                <input type="number" step="0.01" min="0" name="precio" class="form-control" value="{{ old('precio') }}" required>
              </div>

              <div class="col-md-4">
                <label class="form-label fw-semibold">Duración *</label>
                <input type="number" min="1" name="duracion" class="form-control" value="{{ old('duracion', 1) }}" required>
              </div>

              <div class="col-md-4">
                <label class="form-label fw-semibold">Estado *</label>
                <select name="estado" class="form-select" required>
                  <option value="Activo" {{ old('estado', 'Activo') === 'Activo' ? 'selected' : '' }}>Activo</option>
                  <option value="Inactivo" {{ old('estado') === 'Inactivo' ? 'selected' : '' }}>Inactivo</option>
                </select>
              </div>

              <div class="col-12">
                <label class="form-label fw-semibold">Descripción *</label>
                <textarea name="descripcion" rows="3" class="form-control" required>{{ old('descripcion') }}</textarea>
              </div>

              <div class="col-12">
                <label class="form-label fw-semibold">Servicios de mantenimiento incluidos *</label>
                @php
                  $serviciosCrear = collect(old('servicios', []))->map(fn($id) => (int) $id)->all();
                @endphp
                <div class="row g-2 border rounded p-2">
                  @forelse ($servicios as $srv)
                    <div class="col-md-6">
                      <div class="form-check">
                        <input
                          class="form-check-input"
                          type="checkbox"
                          name="servicios[]"
                          value="{{ $srv->id }}"
                          id="crear_paq_srv_{{ $srv->id }}"
                          {{ in_array((int) $srv->id, $serviciosCrear, true) ? 'checked' : '' }}
                        >
                        <label class="form-check-label small" for="crear_paq_srv_{{ $srv->id }}">
                          {{ $srv->nombre }}
                        </label>
                      </div>
                    </div>
                  @empty
                    <div class="col-12 text-muted small">
                      No hay servicios activos registrados aún.
                    </div>
                  @endforelse
                </div>
              </div>
            </div>
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-im-primary">Guardar paquete</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  {{-- Sugerencias de nombres de paquetes --}}
  <datalist id="listaNombresPaquetes">
    <option value="Paquete de mantenimiento preventivo básico">
    <option value="Paquete de mantenimiento industrial completo">
    <option value="Paquete de inspección y diagnóstico">
    <option value="Paquete de mantenimiento de motores">
    <option value="Paquete de mantenimiento periódico premium">
  </datalist>
@endsection