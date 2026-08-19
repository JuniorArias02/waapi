<?php

use Illuminate\Support\Facades\Route;
use App\Modulos\Usuarios\Http\Controladores\AutenticacionController;
use App\Modulos\Usuarios\Http\Controladores\UsuarioController;

Route::post('/login', [AutenticacionController::class, 'login']);

Route::middleware('auth:api')->group(function () {
    Route::get('/usuarios/perfil', [UsuarioController::class, 'perfil']);
    Route::put('/usuarios/perfil', [UsuarioController::class, 'actualizar']);
    Route::put('/usuarios/perfil/password', [UsuarioController::class, 'cambiarPasswordMetodo']);
});
