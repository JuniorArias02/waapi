<?php

use Illuminate\Support\Facades\Route;
use App\Modulos\Sedes\Http\Controladores\SedeController;

Route::middleware('auth:api')->group(function () {
    Route::apiResource('sedes', SedeController::class)->parameters([
        'sedes' => 'sede'
    ]);
});
