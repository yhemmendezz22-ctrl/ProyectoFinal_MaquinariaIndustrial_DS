<?php

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\MaquinariaController;
use App\Http\Controllers\OrdenTrabajoController;
use App\Http\Controllers\PagoController;
use App\Http\Controllers\PaqueteController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServicioController;
use Illuminate\Support\Facades\Route;

// (landing)
Route::get('/', [LandingController::class, 'index'])->name('landing');

// panel administrativo: solo con sesión iniciada
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Perfil (breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // CLIENTES
    Route::get('/clientes', [ClienteController::class, 'index'])->name('clientes.index');
    Route::post('/clientes', [ClienteController::class, 'store'])->name('clientes.store');
    Route::put('/clientes/{cliente}', [ClienteController::class, 'update'])->name('clientes.update');
    Route::delete('/clientes/{id}', [ClienteController::class, 'destroy'])->name('clientes.destroy');
    Route::get('/clientes/{cliente}/maquinaria', [MaquinariaController::class, 'porCliente'])->name('clientes.maquinaria');

    // SERVICIOS
    Route::get('/servicios', [ServicioController::class, 'index'])->name('servicios.index');
    Route::post('/servicios', [ServicioController::class, 'store'])->name('servicios.store');
    Route::put('/servicios/{servicio}', [ServicioController::class, 'update'])->name('servicios.update');
    Route::delete('/servicios/{id}', [ServicioController::class, 'destroy'])->name('servicios.destroy');

    // PAQUETES
    Route::get('/paquetes', [PaqueteController::class, 'index'])->name('paquetes.index');
    Route::post('/paquetes', [PaqueteController::class, 'store'])->name('paquetes.store');
    Route::put('/paquetes/{paquete}', [PaqueteController::class, 'update'])->name('paquetes.update');
    Route::delete('/paquetes/{id}', [PaqueteController::class, 'destroy'])->name('paquetes.destroy');

    // MAQUINARIA
    Route::get('/maquinaria', [MaquinariaController::class, 'index'])->name('maquinaria.index');
    Route::post('/maquinaria', [MaquinariaController::class, 'store'])->name('maquinaria.store');
    Route::put('/maquinaria/{maquinaria}', [MaquinariaController::class, 'update'])->name('maquinaria.update');
    Route::delete('/maquinaria/{id}', [MaquinariaController::class, 'destroy'])->name('maquinaria.destroy');
    Route::get('/maquinaria/{maquinaria}/historial', [OrdenTrabajoController::class, 'historial'])->name('maquinaria.historial');

    // ÓRDENES DE TRABAJO
    Route::get('/ordenes', [OrdenTrabajoController::class, 'index'])->name('ordenes.index');
    Route::post('/ordenes', [OrdenTrabajoController::class, 'store'])->name('ordenes.store');
    Route::put('/ordenes/{orden}', [OrdenTrabajoController::class, 'update'])->name('ordenes.update');
    Route::patch('/ordenes/{orden}/estado', [OrdenTrabajoController::class, 'cambiarEstado'])->name('ordenes.estado');
    Route::delete('/ordenes/{id}', [OrdenTrabajoController::class, 'destroy'])->name('ordenes.destroy');

    // PAGOS
    Route::get('/pagos', [PagoController::class, 'index'])->name('pagos.index');
    Route::post('/pagos', [PagoController::class, 'store'])->name('pagos.store');
    Route::put('/pagos/{pago}', [PagoController::class, 'update'])->name('pagos.update');
    Route::delete('/pagos/{id}', [PagoController::class, 'destroy'])->name('pagos.destroy');
});

// Rutas de login y logout (breeze)
require __DIR__.'/auth.php';