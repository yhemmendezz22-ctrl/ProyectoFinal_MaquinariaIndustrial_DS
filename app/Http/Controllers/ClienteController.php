<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    // Reglas de validación (las usan store y update)
    private function reglas(): array
    {
        return [
            'nombre'             => 'required|string|max:255',
            'tipo_cliente'       => 'required|in:Persona,Empresa',
            'identidad'          => 'nullable|string|max:50',
            'telefono'           => 'required|string|max:30',
            'correo_electronico' => 'required|email|max:255',
            'direccion'          => 'required|string',
            'nombre_empresa'     => 'required_if:tipo_cliente,Empresa|nullable|string|max:255',
            'estado'             => 'required|in:Activo,Inactivo',
        ];
    }

    public function index(Request $request)
    {
        // withCount: cuenta las órdenes de cada cliente (columna ordenes_trabajo_count)
        $query = Cliente::withCount('ordenesTrabajo');

        // Búsqueda por nombre, identidad o empresa
        if ($request->filled('buscar')) {
            $buscar = $request->buscar;
            $query->where(function ($q) use ($buscar) {
                $q->where('nombre', 'like', "%{$buscar}%")
                  ->orWhere('identidad', 'like', "%{$buscar}%")
                  ->orWhere('nombre_empresa', 'like', "%{$buscar}%");
            });
        }

        // Filtros por tipo y estado
        if ($request->filled('tipo_cliente')) {
            $query->where('tipo_cliente', $request->tipo_cliente);
        }
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        // whereHas: solo clientes que tienen órdenes "En proceso"
        if ($request->filled('en_proceso')) {
            $query->whereHas('ordenesTrabajo', function ($q) {
                $q->where('estado', 'En proceso');
            });
        }

        $clientes = $query->orderBy('nombre')->paginate(10)->withQueryString();

        return view('clientes.index', compact('clientes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->reglas(), $this->mensajes());

        Cliente::create($validated);

        return redirect()->route('clientes.index')->with('status', 'Cliente creado correctamente');
    }

    public function update(Request $request, Cliente $cliente)
    {
        $validated = $request->validate($this->reglas(), $this->mensajes());

        $cliente->update($validated);

        return redirect()->route('clientes.index')->with('status', 'Cliente actualizado correctamente');
    }

    public function destroy($id)
    {
        $cliente = Cliente::findOrFail($id);

        // No se borra un cliente que ya tiene órdenes (se perdería su historial)
        if ($cliente->ordenesTrabajo()->exists()) {
            return redirect()->route('clientes.index')
                ->withErrors(['No se puede eliminar el cliente porque tiene órdenes de trabajo registradas.']);
        }

        $cliente->delete();

        return redirect()->route('clientes.index')->with('status', 'Cliente eliminado exitosamente');
    }
}