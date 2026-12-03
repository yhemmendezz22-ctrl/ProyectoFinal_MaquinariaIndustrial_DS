@extends('layouts.panel')

@section('title', 'Maquinaria Industrial')
@section('page_title', 'Maquinaria Industrial')
@section('page_subtitle', 'Registro, consulta y control de maquinaria por cliente.')

@section('page_actions')
  <button type="button" class="btn btn-im-primary" data-bs-toggle="modal" data-bs-target="#modalCrearMaquinaria">
    <i class="bi bi-plus-circle me-1"></i>Nueva Máquina
  </button>
@endsection

@section('content')
  {{-- Filtros y búsqueda --}}
  <div class="card im-card mb-4">
    <div class="card-body p-3 p-md-4">
      <form method="GET" action="{{ route('maquinaria.index') }}" class="row g-3 align-items-end">
        <div class="col-md-4">
          <label for="buscar" class="form-label small fw-semibold">Buscar (nombre, código o serie)</label>
          <input
            type="text"
            class="form-control"
            id="buscar"
            name="buscar"
            value="{{ request('buscar') }}"
            placeholder="Ej. Compresor, MQ-01, SN-998..."
          >
        </div>

        <div class="col-md-2">
          <label for="tipo" class="form-label small fw-semibold">Tipo</label>
          <select class="form-select" id="tipo" name="tipo">
            <option value="">Todos</option>
            @foreach ($tipos as $tipo)
              <option value="{{ $tipo }}" {{ request('tipo') === $tipo ? 'selected' : '' }}>
                {{ $tipo }}
              </option>
            @endforeach
          </select>
        </div>

        <div class="col-md-3">
          <label for="cliente_id" class="form-label small fw-semibold">Cliente</label>
          <select class="form-select" id="cliente_id" name="cliente_id">
            <option value="">Todos</option>
            @foreach ($clientes as $cliente)
              <option value="{{ $cliente->id }}" {{ (string) request('cliente_id') === (string) $cliente->id ? 'selected' : '' }}>
                {{ $cliente->nombre }}
              </option>
            @endforeach
          </select>
        </div>

        <div class="col-md-3">
          <label for="estado" class="form-label small fw-semibold">Estado</label>
          <select class="form-select" id="estado" name="estado">
            <option value="">Todos</option>
            <option value="Operativa" {{ request('estado') === 'Operativa' ? 'selected' : '' }}>Operativa</option>
            <option value="En mantenimiento" {{ request('estado') === 'En mantenimiento' ? 'selected' : '' }}>En mantenimiento</option>
            <option value="Fuera de servicio" {{ request('estado') === 'Fuera de servicio' ? 'selected' : '' }}>Fuera de servicio</option>
          </select>
        </div>

        <div class="col-12 d-flex flex-wrap gap-2">
          <button type="submit" class="btn btn-dark">
            <i class="bi bi-funnel me-1"></i>Filtrar
          </button>
          <a href="{{ route('maquinaria.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-x-circle me-1"></i>Limpiar
          </a>
        </div>
      </form>
    </div>
  </div>

  {{-- Tabla de maquinaria --}}
  <div class="card im-card">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table im-table table-hover align-middle mb-0">
          <thead>
            <tr>
              <th class="ps-4">Código</th>
              <th>Máquina</th>
              <th>Cliente</th>
              <th>Tipo</th>
              <th>Marca / Modelo</th>
              <th>N.º Serie</th>
              <th>Ubicación</th>
              <th>Estado</th>
              <th class="text-end pe-4">Acciones</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($maquinarias as $maquina)
              <tr>
                <td class="ps-4 fw-semibold">{{ $maquina->codigo }}</td>
                <td>
                  <div class="fw-semibold">{{ $maquina->nombre }}</div>
                  @if ($maquina->fecha_adquisicion)
                    <div class="small text-muted">Adq.: {{ $maquina->fecha_adquisicion->format('d/m/Y') }}</div>
                  @endif
                </td>
                <td>{{ $maquina->cliente->nombre ?? '—' }}</td>
                <td>{{ $maquina->tipo }}</td>
                <td>
                  <div>{{ $maquina->marca }}</div>
                  <div class="small text-muted">{{ $maquina->modelo }}</div>
                </td>
                <td><code>{{ $maquina->numero_serie }}</code></td>
                <td>{{ $maquina->ubicacion }}</td>
                <td>
                  @if ($maquina->estado === 'Operativa')
                    <span class="badge text-bg-success">Operativa</span>
                  @elseif ($maquina->estado === 'En mantenimiento')
                    <span class="badge text-bg-warning text-dark">En mantenimiento</span>
                  @else
                    <span class="badge text-bg-danger">Fuera de servicio</span>
                  @endif
                </td>
                <td class="text-end pe-4">
                  <div class="btn-group btn-group-sm" role="group">
                    <button
                      type="button"
                      class="btn btn-outline-secondary"
                      title="Ver detalle"
                      data-bs-toggle="modal"
                      data-bs-target="#modalVerMaquinaria{{ $maquina->id }}"
                    >
                      <i class="bi bi-eye"></i>
                    </button>
                    <button
                      type="button"
                      class="btn btn-outline-dark"
                      title="Editar"
                      data-bs-toggle="modal"
                      data-bs-target="#modalEditarMaquinaria{{ $maquina->id }}"
                    >
                      <i class="bi bi-pencil"></i>
                    </button>
                    <button
                      type="button"
                      class="btn btn-outline-danger"
                      title="Eliminar"
                      data-bs-toggle="modal"
                      data-bs-target="#modalEliminarMaquinaria{{ $maquina->id }}"
                    >
                      <i class="bi bi-trash"></i>
                    </button>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="9" class="text-center py-5 text-muted">
                  No se encontraron registros de maquinaria con los criterios seleccionados.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    @if ($maquinarias->hasPages())
      <div class="card-footer bg-white py-3">
        {{ $maquinarias->links('pagination::bootstrap-5') }}
      </div>
    @endif
  </div>

  {{-- Modales por máquina (Ver, Editar, Eliminar) --}}
  @foreach ($maquinarias as $maquina)
    {{-- Modal Ver --}}
    <div class="modal fade" id="modalVerMaquinaria{{ $maquina->id }}" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title fw-bold">
              <i class="bi bi-cpu me-2"></i>Detalle de Máquina — {{ $maquina->codigo }}
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
          </div>
          <div class="modal-body">
            <dl class="row mb-0">
              <dt class="col-sm-4 text-muted">Cliente</dt>
              <dd class="col-sm-8 fw-semibold">{{ $maquina->cliente->nombre ?? '—' }}</dd>

              <dt class="col-sm-4 text-muted">Código</dt>
              <dd class="col-sm-8">{{ $maquina->codigo }}</dd>

              <dt class="col-sm-4 text-muted">Nombre</dt>
              <dd class="col-sm-8">{{ $maquina->nombre }}</dd>

              <dt class="col-sm-4 text-muted">Tipo</dt>
              <dd class="col-sm-8">{{ $maquina->tipo }}</dd>

              <dt class="col-sm-4 text-muted">Marca / Modelo</dt>
              <dd class="col-sm-8">{{ $maquina->marca }} / {{ $maquina->modelo }}</dd>

              <dt class="col-sm-4 text-muted">Número de serie</dt>
              <dd class="col-sm-8"><code>{{ $maquina->numero_serie }}</code></dd>

              <dt class="col-sm-4 text-muted">Ubicación</dt>
              <dd class="col-sm-8">{{ $maquina->ubicacion }}</dd>

              <dt class="col-sm-4 text-muted">Fecha de adquisición</dt>
              <dd class="col-sm-8">
                {{ $maquina->fecha_adquisicion ? $maquina->fecha_adquisicion->format('d/m/Y') : 'No registrada' }}
              </dd>

              <dt class="col-sm-4 text-muted">Estado</dt>
              <dd class="col-sm-8">{{ $maquina->estado }}</dd>
            </dl>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
          </div>
        </div>
      </div>
    </div>

    {{-- Modal Editar --}}
    <div class="modal fade" id="modalEditarMaquinaria{{ $maquina->id }}" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
          <form method="POST" action="{{ route('maquinaria.update', $maquina) }}">
            @csrf
            @method('PUT')

            <div class="modal-header">
              <h5 class="modal-title fw-bold">
                <i class="bi bi-pencil-square me-2"></i>Editar Máquina — {{ $maquina->codigo }}
              </h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>

            <div class="modal-body">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label fw-semibold">Cliente *</label>
                  <select name="cliente_id" class="form-select" required>
                    @foreach ($clientes as $cliente)
                      <option value="{{ $cliente->id }}" {{ (string) old('cliente_id', $maquina->cliente_id) === (string) $cliente->id ? 'selected' : '' }}>
                        {{ $cliente->nombre }}
                      </option>
                    @endforeach
                  </select>
                </div>

                <div class="col-md-6">
                  <label class="form-label fw-semibold">Código *</label>
                  <input type="text" name="codigo" class="form-control" value="{{ old('codigo', $maquina->codigo) }}" required>
                </div>

                <div class="col-md-6">
                  <label class="form-label fw-semibold">Nombre *</label>
                  <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $maquina->nombre) }}" required>
                </div>

                <div class="col-md-6">
                  <label class="form-label fw-semibold">Tipo *</label>
                  <input type="text" name="tipo" class="form-control" list="listaTiposMaquinaria" value="{{ old('tipo', $maquina->tipo) }}" required>
                </div>

                <div class="col-md-4">
                  <label class="form-label fw-semibold">Marca *</label>
                  <input type="text" name="marca" class="form-control" value="{{ old('marca', $maquina->marca) }}" required>
                </div>

                <div class="col-md-4">
                  <label class="form-label fw-semibold">Modelo *</label>
                  <input type="text" name="modelo" class="form-control" value="{{ old('modelo', $maquina->modelo) }}" required>
                </div>

                <div class="col-md-4">
                  <label class="form-label fw-semibold">Número de serie *</label>
                  <input type="text" name="numero_serie" class="form-control" value="{{ old('numero_serie', $maquina->numero_serie) }}" required>
                </div>

                <div class="col-md-6">
                  <label class="form-label fw-semibold">Ubicación *</label>
                  <input type="text" name="ubicacion" class="form-control" value="{{ old('ubicacion', $maquina->ubicacion) }}" required>
                </div>

                <div class="col-md-3">
                  <label class="form-label fw-semibold">Fecha adquisición</label>
                  <input
                    type="date"
                    name="fecha_adquisicion"
                    class="form-control"
                    value="{{ old('fecha_adquisicion', optional($maquina->fecha_adquisicion)->format('Y-m-d')) }}"
                  >
                </div>

                <div class="col-md-3">
                  <label class="form-label fw-semibold">Estado *</label>
                  <select name="estado" class="form-select" required>
                    @foreach (['Operativa', 'En mantenimiento', 'Fuera de servicio'] as $estadoOp)
                      <option value="{{ $estadoOp }}" {{ old('estado', $maquina->estado) === $estadoOp ? 'selected' : '' }}>
                        {{ $estadoOp }}
                      </option>
                    @endforeach
                  </select>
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
    <div class="modal fade" id="modalEliminarMaquinaria{{ $maquina->id }}" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <form method="POST" action="{{ route('maquinaria.destroy', $maquina->id) }}">
            @csrf
            @method('DELETE')

            <div class="modal-header">
              <h5 class="modal-title fw-bold text-danger">
                <i class="bi bi-exclamation-triangle me-2"></i>Confirmar eliminación
              </h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>

            <div class="modal-body">
              ¿Seguro que deseas eliminar la máquina <strong>{{ $maquina->nombre }}</strong> ({{ $maquina->codigo }})?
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
  <div class="modal fade" id="modalCrearMaquinaria" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <form method="POST" action="{{ route('maquinaria.store') }}">
          @csrf

          <div class="modal-header">
            <h5 class="modal-title fw-bold">
              <i class="bi bi-plus-circle me-2"></i>Registrar Nueva Máquina
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
          </div>

          <div class="modal-body">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label fw-semibold">Cliente *</label>
                <select name="cliente_id" class="form-select" required>
                  <option value="">Seleccione un cliente...</option>
                  @foreach ($clientes as $cliente)
                    <option value="{{ $cliente->id }}" {{ (string) old('cliente_id', request('cliente_id')) === (string) $cliente->id ? 'selected' : '' }}>
                      {{ $cliente->nombre }}
                    </option>
                  @endforeach
                </select>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold">Código *</label>
                <input type="text" name="codigo" class="form-control" value="{{ old('codigo') }}" placeholder="Ej. MQ-001" required>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold">Nombre *</label>
                <input type="text" name="nombre" class="form-control" value="{{ old('nombre') }}" placeholder="Ej. Compresor de tornillo" required>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold">Tipo *</label>
                <input type="text" name="tipo" class="form-control" list="listaTiposMaquinaria" value="{{ old('tipo') }}" placeholder="Ej. Compresor industrial" required>
              </div>

              <div class="col-md-4">
                <label class="form-label fw-semibold">Marca *</label>
                <input type="text" name="marca" class="form-control" value="{{ old('marca') }}" required>
              </div>

              <div class="col-md-4">
                <label class="form-label fw-semibold">Modelo *</label>
                <input type="text" name="modelo" class="form-control" value="{{ old('modelo') }}" required>
              </div>

              <div class="col-md-4">
                <label class="form-label fw-semibold">Número de serie *</label>
                <input type="text" name="numero_serie" class="form-control" value="{{ old('numero_serie') }}" required>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold">Ubicación *</label>
                <input type="text" name="ubicacion" class="form-control" value="{{ old('ubicacion') }}" placeholder="Ej. Planta Norte - Nave 2" required>
              </div>

              <div class="col-md-3">
                <label class="form-label fw-semibold">Fecha adquisición</label>
                <input type="date" name="fecha_adquisicion" class="form-control" value="{{ old('fecha_adquisicion') }}">
              </div>

              <div class="col-md-3">
                <label class="form-label fw-semibold">Estado *</label>
                <select name="estado" class="form-select" required>
                  <option value="Operativa" {{ old('estado', 'Operativa') === 'Operativa' ? 'selected' : '' }}>Operativa</option>
                  <option value="En mantenimiento" {{ old('estado') === 'En mantenimiento' ? 'selected' : '' }}>En mantenimiento</option>
                  <option value="Fuera de servicio" {{ old('estado') === 'Fuera de servicio' ? 'selected' : '' }}>Fuera de servicio</option>
                </select>
              </div>
            </div>
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-im-primary">Guardar máquina</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  {{-- Sugerencias rápidas de tipos de maquinaria --}}
  <datalist id="listaTiposMaquinaria">
    <option value="Motor eléctrico">
    <option value="Compresor industrial">
    <option value="Bomba hidráulica">
    <option value="Banda transportadora">
    <option value="Generador eléctrico">
    <option value="Máquina de corte">
    <option value="Equipo de soldadura">
    <option value="Sistema de refrigeración industrial">
    <option value="Prensa hidráulica">
    <option value="Máquina de producción">
    @foreach ($tipos as $tipoSugerido)
      <option value="{{ $tipoSugerido }}">
    @endforeach
  </datalist>
@endsection