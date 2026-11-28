<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Maquinaria;
use App\Models\OrdenTrabajo;
use App\Models\Paquete;
use App\Models\Servicio;
use Illuminate\Http\Request;

class OrdenTrabajoController extends Controller
{
    private function estados(): array
    {
        return ['Pendiente', 'Programada', 'En proceso', 'Finalizada', 'Cancelada'];
    }

    private function reglas(): array
    {
        return [
            'cliente_id'           => 'required|exists:clientes,id',
            'maquinaria_id'        => 'required|exists:maquinaria,id',
            'paquete_id'           => 'nullable|exists:paquetes,id',
            'fecha_solicitud'      => 'required|date',
            'fecha_programada'     => 'required|date|after_or_equal:fecha_solicitud',
            'fecha_finalizacion'   => 'nullable|date',
            'tipo_mantenimiento'   => 'required|string|max:100',
            'descripcion_problema' => 'required|string',
            'diagnostico'          => 'nullable|string',
            'presupuesto_total'    => 'required|numeric|min:0',
            'estado'               => 'required|in:' . implode(',', $this->estados()),
            'servicios'            => 'nullable|array',
            'servicios.*'          => 'exists:servicios,id',
        ];
    }

    //la máquina elegida debe ser del cliente elegido
    private function maquinaEsDelCliente($maquinariaId, $clienteId): bool
    {
        return Maquinaria::where('id', $maquinariaId)
            ->where('cliente_id', $clienteId)
            ->exists();
    }

    public function index(Request $request)
    {
        // with: trae cliente, máquina, paquete y servicios sin hacer una consulta por cada orden
        $query = OrdenTrabajo::with(['cliente', 'maquinaria', 'paquete', 'servicios']);

        if ($request->filled('buscar')) {
            $query->where('numero_orden', 'like', "%{$request->buscar}%");
        }
        if ($request->filled('cliente_id')) {
            $query->where('cliente_id', $request->cliente_id);
        }

        // whereBetween: órdenes solicitadas entre dos fechas
        if ($request->filled('desde') && $request->filled('hasta')) {
            $query->whereBetween('fecha_solicitud', [$request->desde, $request->hasta]);
        }

        // whereDate: órdenes programadas para un día exacto
        if ($request->filled('fecha_programada')) {
            $query->whereDate('fecha_programada', $request->fecha_programada);
        }

        // whereIn: órdenes en cualquiera de los estados marcados
        if ($request->filled('estados')) {
            $query->whereIn('estado', $request->estados);
        }

        // whereNotIn: solo órdenes activas (ni finalizadas ni canceladas)
        if ($request->filled('solo_activas')) {
            $query->whereNotIn('estado', ['Finalizada', 'Cancelada']);
        }

        // orderBy: solo se permiten estas columnas para ordenar
        $ordenarPor = in_array($request->ordenar, ['fecha_programada', 'fecha_solicitud', 'presupuesto_total'])
            ? $request->ordenar
            : 'fecha_programada';

        $ordenes     = $query->orderBy($ordenarPor, 'desc')->paginate(10)->withQueryString();
        $clientes    = Cliente::orderBy('nombre')->get();
        $maquinarias = Maquinaria::orderBy('nombre')->get();
        $paquetes    = Paquete::where('estado', 'Activo')->orderBy('nombre')->get();
        $servicios   = Servicio::where('estado', 'Activo')->orderBy('nombre')->get();
        $estados     = $this->estados();

        return view('ordenes.index', compact('ordenes', 'clientes', 'maquinarias', 'paquetes', 'servicios', 'estados'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->reglas(), $this->mensajes());

        if (! $this->maquinaEsDelCliente($validated['maquinaria_id'], $validated['cliente_id'])) {
            return back()->withInput()
                ->withErrors(['maquinaria_id' => 'La máquina seleccionada no pertenece al cliente elegido.']);
        }

        // Los servicios van a la tabla intermedia
        $servicios = $validated['servicios'] ?? [];
        unset($validated['servicios']);

        // Se crea con un número temporal y se reemplaza por el definitivo
        $validated['numero_orden'] = 'TEMP-' . uniqid();
        $orden = OrdenTrabajo::create($validated);
        $orden->update([
            'numero_orden' => 'OT-' . date('Y') . '-' . str_pad($orden->id, 4, '0', STR_PAD_LEFT),
        ]);

        $orden->servicios()->sync($servicios);

        return redirect()->route('ordenes.index')
            ->with('status', 'Orden ' . $orden->numero_orden . ' creada correctamente');
    }

    public function update(Request $request, OrdenTrabajo $orden)
    {
        $validated = $request->validate($this->reglas(), $this->mensajes());

        if (! $this->maquinaEsDelCliente($validated['maquinaria_id'], $validated['cliente_id'])) {
            return back()->withInput()
                ->withErrors(['maquinaria_id' => 'La máquina seleccionada no pertenece al cliente elegido.']);
        }

        $servicios = $validated['servicios'] ?? [];
        unset($validated['servicios']);

        // Si se finaliza y no hay fecha de finalización, se usa la de hoy
        if ($validated['estado'] === 'Finalizada' && empty($validated['fecha_finalizacion'])) {
            $validated['fecha_finalizacion'] = now()->toDateString();
        }

        $orden->update($validated);
        $orden->servicios()->sync($servicios);

        return redirect()->route('ordenes.index')->with('status', 'Orden actualizada correctamente');
    }

    // Cambio rápido de estado (Pendiente, Programada, En proceso, Finalizada, Cancelada)
    public function cambiarEstado(Request $request, OrdenTrabajo $orden)
    {
        $request->validate([
            'estado' => 'required|in:' . implode(',', $this->estados()),
        ], $this->mensajes());

        $datos = ['estado' => $request->estado];

        if ($request->estado === 'Finalizada' && ! $orden->fecha_finalizacion) {
            $datos['fecha_finalizacion'] = now()->toDateString();
        }

        $orden->update($datos);

        return back()->with('status', 'Estado de la orden actualizado');
    }

    // Historial de mantenimiento de una máquina
    public function historial(Maquinaria $maquinaria)
    {
        $ordenes = $maquinaria->ordenesTrabajo()
            ->with(['paquete', 'servicios'])
            ->orderByDesc('fecha_solicitud')
            ->get();

        return view('ordenes.historial', compact('maquinaria', 'ordenes'));
    }

    public function destroy($id)
    {
        $orden = OrdenTrabajo::findOrFail($id);

        // No se borra una orden que ya tiene pagos registrados
        if ($orden->pagos()->exists()) {
            return redirect()->route('ordenes.index')
                ->withErrors(['No se puede eliminar la orden porque tiene pagos registrados.']);
        }

        $orden->delete();

        return redirect()->route('ordenes.index')->with('status', 'Orden eliminada exitosamente');
    }
}