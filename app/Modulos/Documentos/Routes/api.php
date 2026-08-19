<?php

use Illuminate\Support\Facades\Route;
use App\Modulos\Documentos\Http\Controladores\DocumentoController;

Route::middleware('auth:api')->group(function () {
    Route::apiResource('documentos', DocumentoController::class)
        ->only(['index', 'store', 'show', 'destroy'])
        ->parameters(['documentos' => 'documento']);
});
