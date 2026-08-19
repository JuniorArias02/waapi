<?php

use Illuminate\Support\Facades\Route;
use App\Modulos\Requerimientos\Http\Controladores\RequerimientoController;

Route::middleware('auth:api')->group(function () {
    Route::apiResource('requerimientos', RequerimientoController::class)->parameters([
        'requerimientos' => 'requerimiento'
    ]);
});
