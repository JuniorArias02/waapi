<?php

use Illuminate\Support\Facades\Route;
use App\Modulos\Proyectos\Http\Controladores\ProyectoController;

Route::middleware('auth:api')->group(function () {
    Route::apiResource('proyectos', ProyectoController::class)->parameters([
        'proyectos' => 'proyecto'
    ]);

    Route::get('proyectos/{proyecto}/versiones', [\App\Modulos\Versiones\Http\Controladores\VersionController::class, 'porProyecto']);
});
