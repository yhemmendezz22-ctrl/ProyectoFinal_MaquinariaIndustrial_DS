<?php

namespace App\Http\Controllers;

class LandingController extends Controller
{
    /**
     * Página pública (landing).
     * Se ampliará después para enviar a la vista los servicios y paquetes desde la base de datos con Eloquent.
     */
    public function index()
    {
        return view('landing.index');
    }
}