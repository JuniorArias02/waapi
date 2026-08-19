<?php

use Illuminate\Support\Facades\Route;
use App\Modulos\CasosPrueba\Http\Controladores\CasoPruebaController;

Route::middleware('auth:api')->group(function () {
    Route::apiResource('casos-prueba', CasoPruebaController::class)->parameters([
        'casos-prueba' => 'caso'
    ]);
});
