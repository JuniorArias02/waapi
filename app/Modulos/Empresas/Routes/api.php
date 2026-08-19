<?php

use Illuminate\Support\Facades\Route;
use App\Modulos\Empresas\Http\Controladores\EmpresaController;

Route::middleware('auth:api')->group(function () {
    Route::apiResource('empresas', EmpresaController::class)->parameters([
        'empresas' => 'empresa'
    ]);
});
