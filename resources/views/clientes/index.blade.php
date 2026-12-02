@extends('layouts.panel')

@section('title', 'Clientes')
@section('page_title', 'Clientes')
@section('page_subtitle', 'Administración de clientes persona y empresa, historial de órdenes y maquinaria.')

@section('page_actions')
  <button type="button" class="btn btn-im-primary" data-bs-toggle="modal" data-bs-target="#modalCrearCliente">
    <i class="bi bi-plus-lg me-1"></i>Nuevo Cliente
  </button>
@endsection

@section('content')
  <div class="card im-card mb-4">
    <div class="card-body">
      <form method="GET" action="{{ route('clientes.index') }}" class="row g-3 align-items-end">
        <div class="col-md-4">
          <label for="buscar" class="form-label fw-semibold">Buscar</label>
          <div class="input-group">
            <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
            <input type="text" id="buscar" name="buscar" value="{{ request('buscar') }}" class="form-control" placeholder="Nombre, identidad o empresa...">
          </div>
        </div>

        <div class="col-md-2">
          <label for="tipo_cliente" class="form-label fw-semibold">Tipo</label>
          <select id="tipo_cliente" name="tipo_cliente" class="form-select">
            <option value="">Todos</option>
            <option value="Persona" @selected(request('tipo_cliente') === 'Persona')>Persona</option>
            <option value="Empresa" @selected(request('tipo_cliente') === 'Empresa')>Empresa</option>
          </select>
        </div>

        <div class="col-md-2">
          <label for="estado" class="form-label fw-semibold">Estado</label>
          <select id="estado" name="estado" class="form-select">
            <option value="">Todos</option>
            <option value="Activo" @selected(request('estado') === 'Activo')>Activo</option>
            <option value="Inactivo" @selected(request('estado') === 'Inactivo')>Inactivo</option>
          </select>
        </div>

        <div class="col-md-2">
          <div class="form-check mb-2">
            <input class="form-check-input" type="checkbox" value="1" id="en_proceso" name="en_proceso" @checked(request()->boolean('en_proceso'))>
            <label class="form-check-label fw-medium" for="en_proceso">
              Órdenes en proceso
            </label>
          </div>
        </div>

        <div class="col-md-2 d-flex gap-2">
          <button type="submit" class="btn btn-dark w-100">
            <i class="bi bi-funnel me-1"></i>Filtrar
          </button>
          <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary" title="Limpiar filtros">
            <i class="bi bi-arrow-counterclockwise"></i>
          </a>
        </div>
      </form>
    </div>
  </div>

  <div class="card im-card">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover im-table mb-0">
          <thead>
            <tr>
              <th>#</th>
              <th>Cliente</th>
              <th>Tipo</th>
              <th>Identidad</th>
              <th>Teléfono</th>
              <th>Correo</th>
              <th>Órdenes</th>
              <th>Estado</th>
              <th class="text-end">Acciones</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($clientes as $cliente)
              <tr>
                <td class="fw-semibold text-muted">{{ $cliente->id }}</td>
                <td>
                  <div class="fw-semibold">{{ $cliente->nombre }}</div>
                  @if ($cliente->nombre_empresa)
                    <div class="small text-muted"><i class="bi bi-building me-1"></i>{{ $cliente->nombre_empresa }}</div>
                  @endif
                </td>
                <td>
                  <span class="badge {{ $cliente->tipo_cliente === 'Empresa' ? 'text-bg-dark' : 'text-bg-secondary' }}">
                    {{ $cliente->tipo_cliente }}
                  </span>
                </td>
                <td>{{ $cliente->identidad ?? '—' }}</td>
                <td>{{ $cliente->telefono }}</td>
                <td>{{ $cliente->correo_electronico }}</td>
                <td>
                  <span class="badge rounded-pill text-bg-warning text-dark">
                    {{ $cliente->ordenes_trabajo_count }}
                  </span>
                </td>
                <td>
                  <span class="badge {{ $cliente->estado === 'Activo' ? 'text-bg-success' : 'text-bg-danger' }}">
                    {{ $cliente->estado }}
                  </span>
                </td>
                <td class="text-end">
                  <div class="btn-group btn-group-sm" role="group">
                    <button type="button" class="btn btn-outline-dark" data-bs-toggle="modal" data-bs-target="#modalVerCliente{{ $cliente->id }}" title="Consultar">
                      <i class="bi bi-eye"></i>
                    </button>
                    <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalEditarCliente{{ $cliente->id }}" title="Editar">
                      <i class="bi bi-pencil"></i>
                    </button>
                    <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalEliminarCliente{{ $cliente->id }}" title="Eliminar">
                      <i class="bi bi-trash"></i>
                    </button>
                  </div>
                </td>
              </tr>

              <div class="modal fade" id="modalVerCliente{{ $cliente->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                  <div class="modal-content">
                    <div class="modal-header bg-dark text-white">
                      <h5 class="modal-title"><i class="bi bi-person-lines-fill text-warning me-2"></i>Detalle de Cliente #{{ $cliente->id }}</h5>
                      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                      <dl class="row mb-0">
                        <dt class="col-sm-4">Nombre</dt>
                        <dd class="col-sm-8">{{ $cliente->nombre }}</dd>

                        <dt class="col-sm-4">Tipo de cliente</dt>
                        <dd class="col-sm-8">{{ $cliente->tipo_cliente }}</dd>

                        <dt class="col-sm-4">Identidad</dt>
                        <dd class="col-sm-8">{{ $cliente->identidad ?? 'No registrada' }}</dd>

                        <dt class="col-sm-4">Empresa</dt>
                        <dd class="col-sm-8">{{ $cliente->nombre_empresa ?? 'No aplica' }}</dd>

                        <dt class="col-sm-4">Teléfono</dt>
                        <dd class="col-sm-8">{{ $cliente->telefono }}</dd>

                        <dt class="col-sm-4">Correo electrónico</dt>
                        <dd class="col-sm-8">{{ $cliente->correo_electronico }}</dd>

                        <dt class="col-sm-4">Dirección</dt>
                        <dd class="col-sm-8">{{ $cliente->direccion }}</dd>

                        <dt class="col-sm-4">Estado</dt>
                        <dd class="col-sm-8">{{ $cliente->estado }}</dd>

                        <dt class="col-sm-4">Órdenes de trabajo</dt>
                        <dd class="col-sm-8">{{ $cliente->ordenes_trabajo_count }}</dd>
                      </dl>
                    </div>
                    <div class="modal-footer justify-content-between">
                      <a href="{{ route('clientes.maquinaria', $cliente) }}" class="btn btn-outline-dark">
                        <i class="bi bi-cpu me-1"></i>Ver Maquinaria
                      </a>
                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                  </div>
                </div>
              </div>

              <div class="modal fade" id="modalEditarCliente{{ $cliente->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                  <div class="modal-content">
                    <form action="{{ route('clientes.update', $cliente) }}" method="POST">
                      @csrf
                      @method('PUT')
                      <div class="modal-header bg-dark text-white">
                        <h5 class="modal-title"><i class="bi bi-pencil-square text-warning me-2"></i>Editar Cliente</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                      </div>
                      <div class="modal-body row g-3">
                        <div class="col-md-6">
                          <label class="form-label fw-semibold">Nombre *</label>
                          <input type="text" name="nombre" value="{{ old('nombre', $cliente->nombre) }}" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                          <label class="form-label fw-semibold">Tipo de cliente *</label>
                          <select name="tipo_cliente" class="form-select" required>
                            <option value="Persona" @selected(old('tipo_cliente', $cliente->tipo_cliente) === 'Persona')>Persona</option>
                            <option value="Empresa" @selected(old('tipo_cliente', $cliente->tipo_cliente) === 'Empresa')>Empresa</option>
                          </select>
                        </div>

                        <div class="col-md-6">
                          <label class="form-label fw-semibold">Identidad</label>
                          <input type="text" name="identidad" value="{{ old('identidad', $cliente->identidad) }}" class="form-control">
                        </div>

                        <div class="col-md-6">
                          <label class="form-label fw-semibold">Nombre de empresa</label>
                          <input type="text" name="nombre_empresa" value="{{ old('nombre_empresa', $cliente->nombre_empresa) }}" class="form-control">
                        </div>

                        <div class="col-md-6">
                          <label class="form-label fw-semibold">Teléfono *</label>
                          <input type="text" name="telefono" value="{{ old('telefono', $cliente->telefono) }}" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                          <label class="form-label fw-semibold">Correo electrónico *</label>
                          <input type="email" name="correo_electronico" value="{{ old('correo_electronico', $cliente->correo_electronico) }}" class="form-control" required>
                        </div>

                        <div class="col-md-8">
                          <label class="form-label fw-semibold">Dirección *</label>
                          <input type="text" name="direccion" value="{{ old('direccion', $cliente->direccion) }}" class="form-control" required>
                        </div>

                        <div class="col-md-4">
                          <label class="form-label fw-semibold">Estado *</label>
                          <select name="estado" class="form-select" required>
                            <option value="Activo" @selected(old('estado', $cliente->estado) === 'Activo')>Activo</option>
                            <option value="Inactivo" @selected(old('estado', $cliente->estado) === 'Inactivo')>Inactivo</option>
                          </select>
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

              <div class="modal fade" id="modalEliminarCliente{{ $cliente->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                  <div class="modal-content">
                    <form action="{{ route('clientes.destroy', $cliente->id) }}" method="POST">
                      @csrf
                      @method('DELETE')
                      <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title"><i class="bi bi-exclamation-octagon me-2"></i>Confirmar eliminación</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                      </div>
                      <div class="modal-body">
                        ¿Seguro que deseas eliminar a <strong>{{ $cliente->nombre }}</strong>? Esta acción no se puede deshacer.
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-danger">Sí, eliminar</button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            @empty
              <tr>
                <td colspan="9" class="text-center py-4 text-muted">
                  No se encontraron clientes con los criterios actuales.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    @if ($clientes->hasPages())
      <div class="card-footer bg-white d-flex justify-content-end">
        {{ $clientes->links('pagination::bootstrap-5') }}
      </div>
    @endif
  </div>

  <div class="modal fade" id="modalCrearCliente" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <form action="{{ route('clientes.store') }}" method="POST">
          @csrf
          <div class="modal-header bg-dark text-white">
            <h5 class="modal-title"><i class="bi bi-person-plus-fill text-warning me-2"></i>Registrar Cliente</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
          </div>
          <div class="modal-body row g-3">
            <div class="col-md-6">
              <label for="create_nombre" class="form-label fw-semibold">Nombre *</label>
              <input type="text" id="create_nombre" name="nombre" value="{{ old('nombre') }}" class="form-control" required>
            </div>

            <div class="col-md-6">
              <label for="create_tipo_cliente" class="form-label fw-semibold">Tipo de cliente *</label>
              <select id="create_tipo_cliente" name="tipo_cliente" class="form-select" required>
                <option value="Persona" @selected(old('tipo_cliente', 'Persona') === 'Persona')>Persona</option>
                <option value="Empresa" @selected(old('tipo_cliente') === 'Empresa')>Empresa</option>
              </select>
            </div>

            <div class="col-md-6">
              <label for="create_identidad" class="form-label fw-semibold">Identidad</label>
              <input type="text" id="create_identidad" name="identidad" value="{{ old('identidad') }}" class="form-control">
            </div>

            <div class="col-md-6">
              <label for="create_nombre_empresa" class="form-label fw-semibold">Nombre de empresa</label>
              <input type="text" id="create_nombre_empresa" name="nombre_empresa" value="{{ old('nombre_empresa') }}" class="form-control">
            </div>

            <div class="col-md-6">
              <label for="create_telefono" class="form-label fw-semibold">Teléfono *</label>
              <input type="text" id="create_telefono" name="telefono" value="{{ old('telefono') }}" class="form-control" required>
            </div>

            <div class="col-md-6">
              <label for="create_correo" class="form-label fw-semibold">Correo electrónico *</label>
              <input type="email" id="create_correo" name="correo_electronico" value="{{ old('correo_electronico') }}" class="form-control" required>
            </div>

            <div class="col-md-8">
              <label for="create_direccion" class="form-label fw-semibold">Dirección *</label>
              <input type="text" id="create_direccion" name="direccion" value="{{ old('direccion') }}" class="form-control" required>
            </div>

            <div class="col-md-4">
              <label for="create_estado" class="form-label fw-semibold">Estado *</label>
              <select id="create_estado" name="estado" class="form-select" required>
                <option value="Activo" @selected(old('estado', 'Activo') === 'Activo')>Activo</option>
                <option value="Inactivo" @selected(old('estado') === 'Inactivo')>Inactivo</option>
              </select>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-im-primary">Guardar cliente</button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endsection