<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\OrdenTrabajo;
use App\Models\Pago;
use Illuminate\Http\Request;

class PagoController extends Controller
{
    private function reglas(): array
    {
        return [
            'orden_trabajo_id' => 'required|exists:ordenes_trabajo,id',
            'fecha_pago'       => 'required|date',
            'monto'            => 'required|numeric|min:0.01',
            'metodo_pago'      => 'required|string|max:50',
            'referencia'       => 'nullable|string|max:100',
            'observacion'      => 'nullable|string',
        ];
    }

    // Saldo = presupuesto de la orden - lo ya pagado (sin contar el pago que se está editando)
    private function saldoDisponible(OrdenTrabajo $orden, $excluirPagoId = null): float
    {
        $pagos = $orden->pagos();

        if ($excluirPagoId) {
            $pagos->where('id', '!=', $excluirPagoId);
        }

        return round((float) $orden->presupuesto_total - (float) $pagos->sum('monto'), 2);
    }

    public function index(Request $request)
    {
        $query = Pago::with('ordenTrabajo.cliente');

        if ($request->filled('orden_trabajo_id')) {
            $query->where('orden_trabajo_id', $request->orden_trabajo_id);
        }
        if ($request->filled('metodo_pago')) {
            $query->where('metodo_pago', $request->metodo_pago);
        }
        if ($request->filled('desde') && $request->filled('hasta')) {
            $query->whereBetween('fecha_pago', [$request->desde, $request->hasta]);
        }

        // sum: total de lo pagado con los filtros aplicados
        $totalIngresos = (clone $query)->sum('monto');

        $pagos = $query->orderByDesc('fecha_pago')->paginate(10)->withQueryString();

        // Órdenes que pueden recibir pagos, con su saldo pendiente (withSum suma sus pagos)
        $ordenes = OrdenTrabajo::with('cliente')
            ->withSum('pagos', 'monto')
            ->where('estado', '!=', 'Cancelada')
            ->orderByDesc('id')
            ->get();

        foreach ($ordenes as $orden) {
            $orden->saldo = $orden->presupuesto_total - ($orden->pagos_sum_monto ?? 0);
        }

        // Total pagado por cada cliente
        $totalesPorCliente = Cliente::with('ordenesTrabajo.pagos')->get()
            ->map(function ($cliente) {
                $cliente->total_pagado = $cliente->ordenesTrabajo->sum(function ($orden) {
                    return $orden->pagos->sum('monto');
                });
                return $cliente;
            })
            ->where('total_pagado', '>', 0)
            ->sortByDesc('total_pagado');

        $metodos = ['Efectivo', 'Transferencia', 'Tarjeta', 'Cheque'];

        return view('pagos.index', compact('pagos', 'ordenes', 'totalIngresos', 'totalesPorCliente', 'metodos'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->reglas(), $this->mensajes());
        $orden = OrdenTrabajo::findOrFail($validated['orden_trabajo_id']);

        if ($orden->estado === 'Cancelada') {
            return back()->withInput()
                ->withErrors(['orden_trabajo_id' => 'No se pueden registrar pagos en una orden cancelada.']);
        }

        // REGLA DEL PROYECTO: el pago no puede superar el saldo pendiente
        $saldo = $this->saldoDisponible($orden);
        if (round((float) $validated['monto'], 2) > $saldo) {
            return back()->withInput()
                ->withErrors(['monto' => 'El monto supera el saldo pendiente de la orden (L ' . number_format($saldo, 2) . ').']);
        }

        Pago::create($validated);

        return redirect()->route('pagos.index')->with('status', 'Pago registrado correctamente');
    }

    public function update(Request $request, Pago $pago)
    {
        $validated = $request->validate($this->reglas(), $this->mensajes());
        $orden = OrdenTrabajo::findOrFail($validated['orden_trabajo_id']);

        if ($orden->estado === 'Cancelada') {
            return back()->withInput()
                ->withErrors(['orden_trabajo_id' => 'No se pueden registrar pagos en una orden cancelada.']);
        }

        // Al editar se excluye este mismo pago del cálculo del saldo
        $saldo = $this->saldoDisponible($orden, $pago->id);
        if (round((float) $validated['monto'], 2) > $saldo) {
            return back()->withInput()
                ->withErrors(['monto' => 'El monto supera el saldo pendiente de la orden (L ' . number_format($saldo, 2) . ').']);
        }

        $pago->update($validated);

        return redirect()->route('pagos.index')->with('status', 'Pago actualizado correctamente');
    }

    public function destroy($id)
    {
        $pago = Pago::findOrFail($id);
        $pago->delete();

        return redirect()->route('pagos.index')->with('status', 'Pago eliminado exitosamente');
    }
}