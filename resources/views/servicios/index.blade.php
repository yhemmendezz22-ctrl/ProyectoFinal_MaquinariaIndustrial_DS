
@extends('layouts.panel')

@section('title', 'Servicios')
@section('page_title', 'Servicios')
@section('page_subtitle', 'Administración de servicios de mantenimiento y reparación industrial.')

@section('page_actions')
    <button type="button" class="btn btn-im-primary" data-bs-toggle="modal" data-bs-target="#modalCrearServicio">
        <i class="bi bi-plus-lg me-1"></i>Nuevo Servicio
    </button>
@endsection

@section('content')
    <div class="card im-card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('servicios.index') }}" class="row g-3 align-items-end">

                <div class="col-md-8">
                    <label for="buscar" class="form-label fw-semibold">Buscar</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                        <input type="text" id="buscar" name="buscar" value="{{ request('buscar') }}" class="form-control" placeholder="Nombre o descripción del servicio...">
                    </div>
                </div>

                <div class="col-md-2">
                    <label for="estado" class="form-label fw-semibold">Estado</label>
                    <select id="estado" name="estado" class="form-select">
                        <option value="">Todos</option>
                        <option value="Activo" @selected(request('estado') === 'Activo')>Activo</option>
                        <option value="Inactivo" @selected(request('estado') === 'Inactivo')>Inactivo</option>
                    </select>
                </div>

                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-dark w-100">
                        <i class="bi bi-funnel me-1"></i>Filtrar
                    </button>
                    <a href="{{ route('servicios.index') }}" class="btn btn-outline-secondary" title="Limpiar filtros">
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
                            <th>Servicio</th>
                            <th>Categoría</th>
                            <th>Precio base</th>
                            <th>Duración</th>
                            <th>Estado</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($servicios as $servicio)
                            <tr>
                                <td class="fw-semibold text-muted">{{ $servicio->id }}</td>

                                <td>
                                    <div class="fw-semibold">{{ $servicio->nombre }}</div>
                                    <div class="small text-muted">{{ $servicio->descripcion }}</div>
                                </td>

                                <td>
                                    <span class="badge text-bg-secondary">
                                        {{ $servicio->categoria }}
                                    </span>
                                </td>

                                <td>L. {{ number_format($servicio->precio_base, 2) }}</td>

                                <td>{{ $servicio->duracion_estimada }} horas</td>

                                <td>
                                    <span class="badge {{ $servicio->estado === 'Activo' ? 'text-bg-success' : 'text-bg-danger' }}">
                                        {{ $servicio->estado }}
                                    </span>
                                </td>

                                <td class="text-end">
                                    <div class="btn-group btn-group-sm" role="group">

                                        <button type="button" class="btn btn-outline-dark" data-bs-toggle="modal" data-bs-target="#modalVerServicio{{ $servicio->id }}" title="Consultar">
                                            <i class="bi bi-eye"></i>
                                        </button>

                                        <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalEditarServicio{{ $servicio->id }}" title="Editar">
                                            <i class="bi bi-pencil"></i>
                                        </button>

                                        <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalEliminarServicio{{ $servicio->id }}" title="Eliminar">
                                            <i class="bi bi-trash"></i>
                                        </button>

                                    </div>
                                </td>
                            </tr>

                            {{-- MODAL CONSULTAR --}}
                            <div class="modal fade" id="modalVerServicio{{ $servicio->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                    <div class="modal-content">

                                        <div class="modal-header bg-dark text-white">
                                            <h5 class="modal-title">
                                                <i class="bi bi-tools text-warning me-2"></i>Detalle de Servicio #{{ $servicio->id }}
                                            </h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                                        </div>

                                        <div class="modal-body">
                                            <dl class="row mb-0">

                                                <dt class="col-sm-4">Nombre</dt>
                                                <dd class="col-sm-8">{{ $servicio->nombre }}</dd>

                                                <dt class="col-sm-4">Categoría</dt>
                                                <dd class="col-sm-8">{{ $servicio->categoria }}</dd>

                                                <dt class="col-sm-4">Descripción</dt>
                                                <dd class="col-sm-8">{{ $servicio->descripcion }}</dd>

                                                <dt class="col-sm-4">Precio base</dt>
                                                <dd class="col-sm-8">L. {{ number_format($servicio->precio_base, 2) }}</dd>

                                                <dt class="col-sm-4">Duración estimada</dt>
                                                <dd class="col-sm-8">{{ $servicio->duracion_estimada }} horas</dd>

                                                <dt class="col-sm-4">Estado</dt>
                                                <dd class="col-sm-8">{{ $servicio->estado }}</dd>

                                            </dl>
                                        </div>

                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                        </div>

                                    </div>
                                </div>
                            </div>

                            {{-- MODAL EDITAR --}}
                            <div class="modal fade" id="modalEditarServicio{{ $servicio->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                    <div class="modal-content">

                                        <form action="{{ route('servicios.update', $servicio) }}" method="POST">
                                            @csrf
                                            @method('PUT')

                                            <div class="modal-header bg-dark text-white">
                                                <h5 class="modal-title">
                                                    <i class="bi bi-pencil-square text-warning me-2"></i>Editar Servicio
                                                </h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                                            </div>

                                            <div class="modal-body row g-3">

                                                <div class="col-md-6">
                                                    <label class="form-label fw-semibold">Nombre *</label>
                                                    <input type="text" name="nombre" value="{{ old('nombre', $servicio->nombre) }}" class="form-control" required>
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label fw-semibold">Categoría *</label>
                                                    <input type="text" name="categoria" value="{{ old('categoria', $servicio->categoria) }}" class="form-control" required>
                                                </div>

                                                <div class="col-12">
                                                    <label class="form-label fw-semibold">Descripción *</label>
                                                    <textarea name="descripcion" class="form-control" rows="3" required>{{ old('descripcion', $servicio->descripcion) }}</textarea>
                                                </div>

                                                <div class="col-md-4">
                                                    <label class="form-label fw-semibold">Precio base (L.) *</label>
                                                    <input type="number" name="precio_base" value="{{ old('precio_base', $servicio->precio_base) }}" class="form-control" min="0" step="0.01" required>
                                                </div>

                                                <div class="col-md-4">
                                                    <label class="form-label fw-semibold">Duración (horas) *</label>
                                                    <input type="number" name="duracion_estimada" value="{{ old('duracion_estimada', $servicio->duracion_estimada) }}" class="form-control" min="1" required>
                                                </div>

                                                <div class="col-md-4">
                                                    <label class="form-label fw-semibold">Estado *</label>
                                                    <select name="estado" class="form-select" required>
                                                        <option value="Activo" @selected(old('estado', $servicio->estado) === 'Activo')>Activo</option>
                                                        <option value="Inactivo" @selected(old('estado', $servicio->estado) === 'Inactivo')>Inactivo</option>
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

                            {{-- MODAL ELIMINAR --}}
                            <div class="modal fade" id="modalEliminarServicio{{ $servicio->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">

                                        <form action="{{ route('servicios.destroy', $servicio->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')

                                            <div class="modal-header bg-danger text-white">
                                                <h5 class="modal-title">
                                                    <i class="bi bi-exclamation-octagon me-2"></i>Confirmar eliminación
                                                </h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                                            </div>

                                            <div class="modal-body">
                                                ¿Seguro que deseas eliminar el servicio <strong>{{ $servicio->nombre }}</strong>? Esta acción no se puede deshacer.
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
                                <td colspan="7" class="text-center py-4 text-muted">
                                    No se encontraron servicios con los criterios actuales.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>

        @if ($servicios->hasPages())
            <div class="card-footer bg-white d-flex justify-content-end">
                {{ $servicios->links('pagination::bootstrap-5') }}
            </div>
        @endif

    </div>

    {{-- MODAL CREAR --}}
    <div class="modal fade" id="modalCrearServicio" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">

                <form action="{{ route('servicios.store') }}" method="POST">
                    @csrf

                    <div class="modal-header bg-dark text-white">
                        <h5 class="modal-title">
                            <i class="bi bi-tools text-warning me-2"></i>Registrar Servicio
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>

                    <div class="modal-body row g-3">

                        <div class="col-md-6">
                            <label for="create_nombre" class="form-label fw-semibold">Nombre *</label>
                            <input type="text" id="create_nombre" name="nombre" value="{{ old('nombre') }}" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label for="create_categoria" class="form-label fw-semibold">Categoría *</label>
                            <input type="text" id="create_categoria" name="categoria" value="{{ old('categoria') }}" class="form-control" required>
                        </div>

                        <div class="col-12">
                            <label for="create_descripcion" class="form-label fw-semibold">Descripción *</label>
                            <textarea id="create_descripcion" name="descripcion" class="form-control" rows="3" required>{{ old('descripcion') }}</textarea>
                        </div>

                        <div class="col-md-4">
                            <label for="create_precio" class="form-label fw-semibold">Precio base (L.) *</label>
                            <input type="number" id="create_precio" name="precio_base" value="{{ old('precio_base') }}" class="form-control" min="0" step="0.01" required>
                        </div>

                        <div class="col-md-4">
                            <label for="create_duracion" class="form-label fw-semibold">Duración (horas) *</label>
                            <input type="number" id="create_duracion" name="duracion_estimada" value="{{ old('duracion_estimada') }}" class="form-control" min="1" required>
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
                        <button type="submit" class="btn btn-im-primary">Guardar servicio</button>
                    </div>

                </form>
            </div>
        </div>
    </div>

@endsection
