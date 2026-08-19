<?php

use Illuminate\Support\Facades\Route;
use App\Modulos\Ejecuciones\Http\Controladores\EjecucionController;

Route::middleware('auth:api')->group(function () {
    Route::apiResource('ejecuciones', EjecucionController::class)->parameters([
        'ejecuciones' => 'ejecucion'
    ]);
});
