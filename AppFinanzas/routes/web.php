<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EstadoCuentaController;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\MetaController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\PresupuestoController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\TransaccionController;
use App\Http\Middleware\NoCache;
use Illuminate\Support\Facades\Route;

// ---- Solo para quien NO ha iniciado sesión ----
Route::middleware(['guest', NoCache::class])->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/registro', [AuthController::class, 'showRegistro'])->name('registro');
    Route::post('/registro', [AuthController::class, 'registro'])->name('registro.post');
});

// ---- Todo lo demás exige haber iniciado sesión ----
Route::middleware(['auth', NoCache::class])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Inicio, perfil y reportes (Integrante 1)
    Route::get('/', [InicioController::class, 'index'])->name('inicio');
    Route::get('/perfil', [PerfilController::class, 'edit'])->name('perfil.edit');
    Route::put('/perfil', [PerfilController::class, 'update'])->name('perfil.update');
    Route::put('/perfil/password', [PerfilController::class, 'password'])->name('perfil.password');
    Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');

    // Transacciones y estado de cuenta
    // (el parámetro se llama "transaccion": Laravel singularizaría "transacciones" mal por sí solo)
    Route::resource('transacciones', TransaccionController::class)
        ->except('show')
        ->parameters(['transacciones' => 'transaccion']);
    Route::get('/estado-de-cuenta', [EstadoCuentaController::class, 'index'])->name('estado.index');
    Route::get('/estado-de-cuenta/exportar', [EstadoCuentaController::class, 'exportar'])->name('estado.exportar');

    Route::resource('presupuestos', PresupuestoController::class)
        ->only(['index', 'store', 'update', 'destroy']);

    Route::resource('metas', MetaController::class)
        ->only(['index', 'store', 'update', 'destroy']);

    Route::post('/metas/{meta}/abonos', [MetaController::class, 'abonar'])
        ->name('metas.abonos.store');
});
