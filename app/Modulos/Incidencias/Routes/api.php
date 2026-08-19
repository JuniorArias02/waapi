<?php

use Illuminate\Support\Facades\Route;
use App\Modulos\Incidencias\Http\Controladores\IncidenciaController;

Route::middleware('auth:api')->group(function () {
    Route::apiResource('incidencias', IncidenciaController::class)->parameters([
        'incidencias' => 'incidencia'
    ]);
});
