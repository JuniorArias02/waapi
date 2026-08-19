<?php

use Illuminate\Support\Facades\Route;
use App\Modulos\CiclosPrueba\Http\Controladores\CicloPruebaController;

Route::middleware('auth:api')->group(function () {
    Route::apiResource('ciclos-prueba', CicloPruebaController::class)->parameters([
        'ciclos-prueba' => 'ciclo'
    ]);

    Route::prefix('ciclos-prueba/{ciclo}')->group(function () {
        Route::get('resumen', [\App\Modulos\CiclosPrueba\Http\Controladores\DashboardCicloController::class, 'resumen']);
        Route::get('ejecuciones', [\App\Modulos\CiclosPrueba\Http\Controladores\DashboardCicloController::class, 'ejecuciones']);
        Route::get('casos-disponibles', [\App\Modulos\CiclosPrueba\Http\Controladores\DashboardCicloController::class, 'casosDisponibles']);
        Route::get('incidencias', [\App\Modulos\CiclosPrueba\Http\Controladores\DashboardCicloController::class, 'incidencias']);
        
        // CRUD Actividades de Ciclo
        Route::get('actividades', [\App\Modulos\CiclosPrueba\Http\Controladores\ActividadCicloController::class, 'index']);
        Route::post('actividades', [\App\Modulos\CiclosPrueba\Http\Controladores\ActividadCicloController::class, 'store']);
        Route::put('actividades/reordenar', [\App\Modulos\CiclosPrueba\Http\Controladores\ActividadCicloController::class, 'reordenar']);
        Route::put('actividades/{id}', [\App\Modulos\CiclosPrueba\Http\Controladores\ActividadCicloController::class, 'update']);
        Route::delete('actividades/{id}', [\App\Modulos\CiclosPrueba\Http\Controladores\ActividadCicloController::class, 'destroy']);
    });
});
