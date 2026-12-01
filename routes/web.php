<?php

use App\Http\Controllers\MetaController;
use App\Http\Controllers\PresupuestoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::resource('presupuestos', PresupuestoController::class)
        ->only(['index', 'store', 'update', 'destroy']);

    Route::resource('metas', MetaController::class)
        ->only(['index', 'store', 'update', 'destroy']);

    Route::post('/metas/{meta}/abonos', [MetaController::class, 'abonar'])
        ->name('metas.abonos.store');
});
