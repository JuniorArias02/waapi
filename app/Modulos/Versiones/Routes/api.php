<?php

use Illuminate\Support\Facades\Route;
use App\Modulos\Versiones\Http\Controladores\VersionController;

Route::middleware('auth:api')->group(function () {
    Route::apiResource('versiones', VersionController::class)->parameters([
        'versiones' => 'version'
    ]);

    Route::get('versiones/{version}/resumen', [\App\Modulos\Versiones\Http\Controladores\DashboardVersionController::class, 'resumen']);
    Route::get('versiones/{version}/requerimientos', [\App\Modulos\Versiones\Http\Controladores\DashboardVersionController::class, 'requerimientos']);
    Route::get('versiones/{version}/ciclos-prueba', [\App\Modulos\Versiones\Http\Controladores\DashboardVersionController::class, 'ciclosPrueba']);
    Route::get('versiones/{version}/casos-prueba', [\App\Modulos\Versiones\Http\Controladores\DashboardVersionController::class, 'casosPrueba']);
    Route::get('versiones/{version}/incidencias', [\App\Modulos\Versiones\Http\Controladores\DashboardVersionController::class, 'incidencias']);
});
