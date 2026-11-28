<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Maquinaria;
use Illuminate\Http\Request;

class MaquinariaController extends Controller
{
    private function reglas(): array
    {
        return [
            'cliente_id'        => 'required|exists:clientes,id',
            'codigo'            => 'required|string|max:50',
            'nombre'            => 'required|string|max:255',
            'tipo'              => 'required|string|max:100',
            'marca'             => 'required|string|max:100',
            'modelo'            => 'required|string|max:100',
            'numero_serie'      => 'required|string|max:100',
            'ubicacion'         => 'required|string|max:255',
            'fecha_adquisicion' => 'nullable|date',
            'estado'            => 'required|in:Operativa,En mantenimiento,Fuera de servicio',
        ];
    }

    public function index(Request $request)
    {
        $query = Maquinaria::with('cliente');

        // Búsqueda por nombre, código o número de serie
        if ($request->filled('buscar')) {
            $buscar = $request->buscar;
            $query->where(function ($q) use ($buscar) {
                $q->where('nombre', 'like', "%{$buscar}%")
                  ->orWhere('codigo', 'like', "%{$buscar}%")
                  ->orWhere('numero_serie', 'like', "%{$buscar}%");
            });
        }

        // Filtros por tipo, cliente y estado
        if ($request->filled('tipo')) {
            $query->where('tipo', $request->tipo);
        }
        if ($request->filled('cliente_id')) {
            $query->where('cliente_id', $request->cliente_id);
        }
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        $maquinarias = $query->orderBy('nombre')->paginate(10)->withQueryString();
        $clientes    = Cliente::orderBy('nombre')->get();
        $tipos       = Maquinaria::distinct()->orderBy('tipo')->pluck('tipo');

        return view('maquinaria.index', compact('maquinarias', 'clientes', 'tipos'));
    }

    // Máquinas de un cliente: reutiliza el listado con el filtro de cliente ya puesto
    public function porCliente(Cliente $cliente)
    {
        return redirect()->route('maquinaria.index', ['cliente_id' => $cliente->id]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->reglas(), $this->mensajes());

        Maquinaria::create($validated);

        return redirect()->route('maquinaria.index')->with('status', 'Máquina registrada correctamente');
    }

    public function update(Request $request, Maquinaria $maquinaria)
    {
        $validated = $request->validate($this->reglas(), $this->mensajes());

        $maquinaria->update($validated);

        return redirect()->route('maquinaria.index')->with('status', 'Máquina actualizada correctamente');
    }

    public function destroy($id)
    {
        $maquinaria = Maquinaria::findOrFail($id);

        // No se borra una máquina con historial de mantenimiento
        if ($maquinaria->ordenesTrabajo()->exists()) {
            return redirect()->route('maquinaria.index')
                ->withErrors(['No se puede eliminar la máquina porque tiene órdenes de trabajo registradas.']);
        }

        $maquinaria->delete();

        return redirect()->route('maquinaria.index')->with('status', 'Máquina eliminada exitosamente');
    }
}