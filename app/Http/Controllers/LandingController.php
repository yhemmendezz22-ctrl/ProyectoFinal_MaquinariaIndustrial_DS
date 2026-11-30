<?php

namespace App\Http\Controllers;

use App\Models\Servicio;
use App\Models\Paquete;

class LandingController extends Controller
{
    public function index()
    {
        $servicios = Servicio::all();
        $paquetes = Paquete::all();

        return view('landing.index', compact('servicios', 'paquetes'));
    }
}