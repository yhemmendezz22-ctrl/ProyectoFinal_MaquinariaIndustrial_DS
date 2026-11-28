<?php

namespace App\Http\Controllers;

use App\Models\Servicio;
use Illuminate\Http\Request;

class ServicioController extends Controller
{
    private function reglas(): array
    {
        return [
            'nombre'            => 'required|string|max:255',
            'categoria'         => 'required|string|max:100',
            'descripcion'       => 'required|string',
            'precio_base'       => 'required|numeric|min:0',
            'duracion_estimada' => 'required|integer|min:1',
            'estado'            => 'required|in:Activo,Inactivo',
        ];
    }

    public function index(Request $request)
    {
        $query = Servicio::query();

        if ($request->filled('buscar')) {
            $buscar = $request->buscar;
            $query->where(function ($q) use ($buscar) {
                $q->where('nombre', 'like', "%{$buscar}%")
                  ->orWhere('categoria', 'like', "%{$buscar}%");
            });
        }
        if ($request->filled('categoria')) {
            $query->where('categoria', $request->categoria);
        }
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        $servicios  = $query->orderBy('nombre')->paginate(10)->withQueryString();
        $categorias = Servicio::distinct()->orderBy('categoria')->pluck('categoria');

        return view('servicios.index', compact('servicios', 'categorias'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->reglas(), $this->mensajes());

        Servicio::create($validated);

        return redirect()->route('servicios.index')->with('status', 'Servicio creado correctamente');
    }

    public function update(Request $request, Servicio $servicio)
    {
        $validated = $request->validate($this->reglas(), $this->mensajes());

        $servicio->update($validated);

        return redirect()->route('servicios.index')->with('status', 'Servicio actualizado correctamente');
    }

    public function destroy($id)
    {
        $servicio = Servicio::findOrFail($id);

        // No se borra un servicio que ya fue contratado en alguna orden
        if ($servicio->ordenesTrabajo()->exists()) {
            return redirect()->route('servicios.index')
                ->withErrors(['No se puede eliminar el servicio porque está incluido en órdenes de trabajo.']);
        }

        $servicio->delete();

        return redirect()->route('servicios.index')->with('status', 'Servicio eliminado exitosamente');
    }
}