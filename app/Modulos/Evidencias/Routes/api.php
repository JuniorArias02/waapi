<?php

use Illuminate\Support\Facades\Route;
use App\Modulos\Evidencias\Http\Controladores\EvidenciaController;

Route::middleware('auth:api')->group(function () {
    Route::apiResource('evidencias', EvidenciaController::class)
        ->only(['index', 'store', 'show', 'destroy'])
        ->parameters(['evidencias' => 'evidencia']);
});
