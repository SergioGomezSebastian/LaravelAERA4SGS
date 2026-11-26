<?php

use App\Http\Controllers\EstadisticasControllerSGS;
use App\Http\Controllers\VideojuegoControllerSGS;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/videojuegos');
});

Route::prefix('videojuegos')->group(function () {
    Route::get('/', [VideojuegoControllerSGS::class, 'index']);
    Route::get('/plataformas', [VideojuegoControllerSGS::class, 'plataformas']);
    Route::get('/{id}', [VideojuegoControllerSGS::class, 'show']);
});

// Controlador invocable protegido con el middleware auth
Route::get('/estadisticas', EstadisticasControllerSGS::class)->middleware('auth');

