<?php

namespace App\Http\Controllers;

use App\Models\Paquete;
use App\Models\Servicio;
use Illuminate\Http\Request;

class PaqueteController extends Controller
{
    private function reglas(): array
    {
        return [
            'nombre'      => 'required|string|max:255',
            'descripcion' => 'required|string',
            'precio'      => 'required|numeric|min:0',
            'duracion'    => 'required|integer|min:1',
            'estado'      => 'required|in:Activo,Inactivo',
            'servicios'   => 'required|array|min:1',   // servicios que incluye el paquete
            'servicios.*' => 'exists:servicios,id',
        ];
    }

    public function index(Request $request)
    {
        // with: trae los servicios de cada paquete en una sola consulta extra
        $query = Paquete::with('servicios');

        if ($request->filled('buscar')) {
            $query->where('nombre', 'like', "%{$request->buscar}%");
        }
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        $paquetes  = $query->orderBy('nombre')->paginate(10)->withQueryString();
        $servicios = Servicio::where('estado', 'Activo')->orderBy('nombre')->get(); // para el formulario

        return view('paquetes.index', compact('paquetes', 'servicios'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->reglas(), $this->mensajes());

        // Los servicios van a la tabla intermedia, no a la tabla paquetes
        $servicios = $validated['servicios'];
        unset($validated['servicios']);

        $paquete = Paquete::create($validated);
        $paquete->servicios()->sync($servicios);

        return redirect()->route('paquetes.index')->with('status', 'Paquete creado correctamente');
    }

    public function update(Request $request, Paquete $paquete)
    {
        $validated = $request->validate($this->reglas(), $this->mensajes());

        $servicios = $validated['servicios'];
        unset($validated['servicios']);

        $paquete->update($validated);
        $paquete->servicios()->sync($servicios);

        return redirect()->route('paquetes.index')->with('status', 'Paquete actualizado correctamente');
    }

    public function destroy($id)
    {
        $paquete = Paquete::findOrFail($id);
        $paquete->delete();

        return redirect()->route('paquetes.index')->with('status', 'Paquete eliminado exitosamente');
    }
}