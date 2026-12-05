
@extends('layouts.panel')

@section('title', 'Administración de Pagos')
@section('page_title', 'Administración de Pagos')
@section('page_subtitle', 'Registro, consulta y control de pagos de las órdenes de trabajo.')

@section('page_actions')
    <button type="button" class="btn btn-im-primary"
        data-bs-toggle="modal" data-bs-target="#modalCrearPago">
        <i class="bi bi-plus-circle me-1"></i>Registrar Pago
    </button>
@endsection

@section('content')

    {{-- Tarjetas principales --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card im-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <i class="bi bi-cash-stack fs-1 text-warning"></i>
                    <div>
                        <div class="text-muted small">Total de pagos</div>
                        <div class="fs-4 fw-bold">
                            L {{ number_format($totalIngresos, 2) }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card im-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <i class="bi bi-receipt fs-1 text-warning"></i>
                    <div>
                        <div class="text-muted small">Pagos registrados</div>
                        <div class="fs-4 fw-bold">
                            {{ $pagos->total() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card im-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <i class="bi bi-clock-history fs-1 text-warning"></i>
                    <div>
                        <div class="text-muted small">Órdenes con saldo pendiente</div>
                        <div class="fs-4 fw-bold">
                            {{ $ordenes->where('saldo', '>', 0)->count() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Filtros --}}
    <div class="card im-card mb-4">
        <div class="card-body p-3 p-md-4">

            <form method="GET" action="{{ route('pagos.index') }}"
                class="row g-3 align-items-end">

                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Orden de trabajo</label>
                    <select name="orden_trabajo_id" class="form-select">
                        <option value="">Todas las órdenes</option>
                        @foreach ($ordenes as $orden)
                            <option value="{{ $orden->id }}"
                                {{ request('orden_trabajo_id') == $orden->id ? 'selected' : '' }}>
                                {{ $orden->numero_orden }} - {{ $orden->cliente->nombre ?? 'Sin cliente' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Método de pago</label>
                    <select name="metodo_pago" class="form-select">
                        <option value="">Todos</option>
                        @foreach ($metodos as $metodo)
                            <option value="{{ $metodo }}"
                                {{ request('metodo_pago') === $metodo ? 'selected' : '' }}>
                                {{ $metodo }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Desde</label>
                    <input type="date" name="desde" class="form-control"
                        value="{{ request('desde') }}">
                </div>

                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Hasta</label>
                    <input type="date" name="hasta" class="form-control"
                        value="{{ request('hasta') }}">
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-dark">
                        <i class="bi bi-funnel me-1"></i>Filtrar
                    </button>

                    <a href="{{ route('pagos.index') }}"
                        class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle me-1"></i>Limpiar
                    </a>
                </div>

            </form>
        </div>
    </div>

    {{-- Tabla de pagos --}}
    <div class="card im-card mb-4">

        <div class="card-body pb-0">
            <h2 class="h6 fw-bold mb-3">Pagos registrados</h2>
        </div>

        <div class="table-responsive">
            <table class="table im-table table-hover align-middle mb-0">

                <thead>
                    <tr>
                        <th class="ps-4">Fecha</th>
                        <th>Orden</th>
                        <th>Cliente</th>
                        <th>Método</th>
                        <th>Referencia</th>
                        <th class="text-end">Monto</th>
                        <th class="text-end pe-4">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pagos as $pago)
                        <tr>
                            <td class="ps-4">
                                {{ \Carbon\Carbon::parse($pago->fecha_pago)->format('d/m/Y') }}
                            </td>

                            <td class="fw-semibold">
                                {{ $pago->ordenTrabajo->numero_orden ?? '—' }}
                            </td>

                            <td>
                                {{ $pago->ordenTrabajo->cliente->nombre ?? '—' }}
                            </td>

                            <td>
                                <span class="badge text-bg-secondary">
                                    {{ $pago->metodo_pago }}
                                </span>
                            </td>

                            <td>
                                {{ $pago->referencia ?: '—' }}
                            </td>

                            <td class="text-end fw-semibold">
                                L {{ number_format((float) $pago->monto, 2) }}
                            </td>

                            <td class="text-end pe-4">
                                <div class="btn-group btn-group-sm">

                                    {{-- Editar --}}
                                    <button type="button"
                                        class="btn btn-outline-dark"
                                        title="Editar pago"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEditarPago{{ $pago->id }}">
                                        <i class="bi bi-pencil"></i>
                                    </button>

                                    {{-- Eliminar --}}
                                    <button type="button"
                                        class="btn btn-outline-danger"
                                        title="Eliminar pago"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEliminarPago{{ $pago->id }}">
                                        <i class="bi bi-trash"></i>
                                    </button>

                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-cash-stack fs-2 d-block mb-2"></i>
                                No hay pagos registrados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        @if ($pagos->hasPages())
            <div class="card-footer bg-white py-3">
                {{ $pagos->links() }}
            </div>
        @endif

    </div>

    {{-- Saldos pendientes por orden --}}
    <div class="card im-card mb-4">

        <div class="card-body pb-0">
            <h2 class="h6 fw-bold mb-3">Saldos pendientes por orden de trabajo</h2>
        </div>

        <div class="table-responsive">
            <table class="table im-table table-hover mb-0">

                <thead>
                    <tr>
                        <th class="ps-4">Orden</th>
                        <th>Cliente</th>
                        <th>Presupuesto</th>
                        <th>Pagado</th>
                        <th class="text-end pe-4">Saldo pendiente</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($ordenes as $orden)
                        <tr>
                            <td class="ps-4 fw-semibold">
                                {{ $orden->numero_orden }}
                            </td>

                            <td>
                                {{ $orden->cliente->nombre ?? '—' }}
                            </td>

                            <td>
                                L {{ number_format((float) $orden->presupuesto_total, 2) }}
                            </td>

                            <td>
                                L {{ number_format((float) ($orden->pagos_sum_monto ?? 0), 2) }}
                            </td>

                            <td class="text-end pe-4 fw-bold">
                                <span class="{{ $orden->saldo > 0 ? 'text-danger' : 'text-success' }}">
                                    L {{ number_format(max(0, $orden->saldo), 2) }}
                                </span>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                No hay órdenes disponibles.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>

    {{-- Total pagado por cliente --}}
    <div class="card im-card">

        <div class="card-body pb-0">
            <h2 class="h6 fw-bold mb-3">Total pagado por cliente</h2>
        </div>

        <div class="table-responsive">
            <table class="table im-table table-hover mb-0">

                <thead>
                    <tr>
                        <th class="ps-4">Cliente</th>
                        <th class="text-end pe-4">Total pagado</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($totalesPorCliente as $cliente)
                        <tr>
                            <td class="ps-4 fw-semibold">
                                {{ $cliente->nombre }}
                            </td>

                            <td class="text-end pe-4 fw-bold">
                                L {{ number_format((float) $cliente->total_pagado, 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="text-center py-4 text-muted">
                                Todavía no hay pagos por cliente.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>


    {{-- Modal para registrar pago --}}
    <div class="modal fade" id="modalCrearPago" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">

                <form method="POST" action="{{ route('pagos.store') }}">
                    @csrf

                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">
                            <i class="bi bi-plus-circle me-2"></i>Registrar nuevo pago
                        </h5>
                        <button type="button" class="btn-close"
                            data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Orden de trabajo *</label>
                                <select name="orden_trabajo_id" class="form-select" required>
                                    <option value="">Seleccione una orden</option>
                                    @foreach ($ordenes as $orden)
                                        <option value="{{ $orden->id }}"
                                            {{ old('orden_trabajo_id') == $orden->id ? 'selected' : '' }}
                                            {{ $orden->saldo <= 0 ? 'disabled' : '' }}>
                                            {{ $orden->numero_orden }} -
                                            {{ $orden->cliente->nombre ?? 'Sin cliente' }}
                                            (Saldo: L {{ number_format(max(0, $orden->saldo), 2) }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Fecha de pago *</label>
                                <input type="date" name="fecha_pago" class="form-control"
                                    value="{{ old('fecha_pago', date('Y-m-d')) }}" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Monto (L) *</label>
                                <input type="number" name="monto" class="form-control"
                                    step="0.01" min="0.01"
                                    value="{{ old('monto') }}" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Método de pago *</label>
                                <select name="metodo_pago" class="form-select" required>
                                    <option value="">Seleccione un método</option>
                                    @foreach ($metodos as $metodo)
                                        <option value="{{ $metodo }}"
                                            {{ old('metodo_pago') === $metodo ? 'selected' : '' }}>
                                            {{ $metodo }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">Referencia</label>
                                <input type="text" name="referencia" class="form-control"
                                    maxlength="100" value="{{ old('referencia') }}"
                                    placeholder="Número de transferencia o comprobante">
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">Observación</label>
                                <textarea name="observacion" class="form-control" rows="3"
                                    placeholder="Observaciones del pago">{{ old('observacion') }}</textarea>
                            </div>

                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary"
                            data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-im-primary">
                            Guardar pago
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>


    {{-- Modales de edición y eliminación --}}
    @foreach ($pagos as $pago)

        {{-- Modal editar --}}
        <div class="modal fade" id="modalEditarPago{{ $pago->id }}"
            tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">

                    <form method="POST" action="{{ route('pagos.update', $pago) }}">
                        @csrf
                        @method('PUT')

                        <div class="modal-header">
                            <h5 class="modal-title fw-bold">
                                Editar pago
                            </h5>
                            <button type="button" class="btn-close"
                                data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">
                            <div class="row g-3">

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Orden de trabajo *</label>
                                    <select name="orden_trabajo_id" class="form-select" required>
                                        @foreach ($ordenes as $orden)
                                            <option value="{{ $orden->id }}"
                                                {{ $pago->orden_trabajo_id == $orden->id ? 'selected' : '' }}>
                                                {{ $orden->numero_orden }} -
                                                {{ $orden->cliente->nombre ?? 'Sin cliente' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Fecha de pago *</label>
                                    <input type="date" name="fecha_pago" class="form-control"
                                        value="{{ \Carbon\Carbon::parse($pago->fecha_pago)->format('Y-m-d') }}"
                                        required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Monto (L) *</label>
                                    <input type="number" name="monto" class="form-control"
                                        step="0.01" min="0.01"
                                        value="{{ $pago->monto }}" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Método de pago *</label>
                                    <select name="metodo_pago" class="form-select" required>
                                        @foreach ($metodos as $metodo)
                                            <option value="{{ $metodo }}"
                                                {{ $pago->metodo_pago === $metodo ? 'selected' : '' }}>
                                                {{ $metodo }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-semibold">Referencia</label>
                                    <input type="text" name="referencia" class="form-control"
                                        maxlength="100" value="{{ $pago->referencia }}">
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-semibold">Observación</label>
                                    <textarea name="observacion" class="form-control"
                                        rows="3">{{ $pago->observacion }}</textarea>
                                </div>

                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary"
                                data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-im-primary">
                                Guardar cambios
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>


        {{-- Modal eliminar --}}
        <div class="modal fade" id="modalEliminarPago{{ $pago->id }}"
            tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">

                    <form method="POST" action="{{ route('pagos.destroy', $pago) }}">
                        @csrf
                        @method('DELETE')

                        <div class="modal-header">
                            <h5 class="modal-title fw-bold text-danger">
                                Confirmar eliminación
                            </h5>
                            <button type="button" class="btn-close"
                                data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">
                            ¿Seguro que deseas eliminar este pago de
                            <strong>
                                L {{ number_format((float) $pago->monto, 2) }}
                            </strong>
                            correspondiente a la orden
                            <strong>{{ $pago->ordenTrabajo->numero_orden ?? '—' }}</strong>?
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary"
                                data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-danger">
                                Eliminar pago
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>

    @endforeach

@endsection
