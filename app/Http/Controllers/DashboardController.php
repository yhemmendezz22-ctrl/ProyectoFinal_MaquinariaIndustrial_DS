<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Maquinaria;
use App\Models\OrdenTrabajo;
use App\Models\Pago;
use App\Models\Servicio;

class DashboardController extends Controller
{
    public function index()
    {
        //TARJETAS 
        $totalClientes     = Cliente::count();
        $totalOrdenes      = OrdenTrabajo::count();
        $ordenesPendientes = OrdenTrabajo::where('estado', 'Pendiente')->count();
        $ordenesEnProceso  = OrdenTrabajo::where('estado', 'En proceso')->count();

        // sum: lo cobrado en total
        $ingresos = Pago::sum('monto');

        // Saldo pendiente = presupuesto de las órdenes no canceladas - lo pagado en ellas
        $presupuestado = OrdenTrabajo::where('estado', '!=', 'Cancelada')->sum('presupuesto_total');
        $pagadoActivas = Pago::whereHas('ordenTrabajo', function ($q) {
            $q->where('estado', '!=', 'Cancelada');
        })->sum('monto');
        $saldoPendiente = $presupuestado - $pagadoActivas;

        $serviciosActivos    = Servicio::where('estado', 'Activo')->count();
        $maquinariaOperativa = Maquinaria::where('estado', 'Operativa')->count();

        //GRÁFICOS Y LISTADOS (groupBy)*
        $ordenesPorMes = OrdenTrabajo::selectRaw("DATE_FORMAT(fecha_solicitud, '%Y-%m') as mes, COUNT(*) as total")
            ->groupBy('mes')->orderBy('mes')->get();

        $ingresosPorMes = Pago::selectRaw("DATE_FORMAT(fecha_pago, '%Y-%m') as mes, SUM(monto) as total")
            ->groupBy('mes')->orderBy('mes')->get();

        $ordenesPorEstado = OrdenTrabajo::selectRaw('estado, COUNT(*) as total')
            ->groupBy('estado')->get();

        // Top 5 clientes con más órdenes (withCount + orderBy)
        $topClientes = Cliente::withCount('ordenesTrabajo')
            ->orderByDesc('ordenes_trabajo_count')->take(5)->get();

        // Últimas 5 órdenes registradas
        $ultimasOrdenes = OrdenTrabajo::with(['cliente', 'maquinaria'])
            ->orderByDesc('fecha_solicitud')->orderByDesc('id')->take(5)->get();

        // Servicios más contratados
        $serviciosTop = Servicio::withCount('ordenesTrabajo')
            ->orderByDesc('ordenes_trabajo_count')->take(5)->get();

        return view('dashboard', compact(
            'totalClientes', 'totalOrdenes', 'ordenesPendientes', 'ordenesEnProceso',
            'ingresos', 'saldoPendiente', 'serviciosActivos', 'maquinariaOperativa',
            'ordenesPorMes', 'ingresosPorMes', 'ordenesPorEstado',
            'topClientes', 'ultimasOrdenes', 'serviciosTop'
        ));
    }
}