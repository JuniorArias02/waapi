<?php

use Illuminate\Support\Facades\Route;
use App\Modulos\Dashboard\Http\Controladores\DashboardController;

Route::middleware('auth:api')->group(function () {
    Route::get('dashboard/resumen', [DashboardController::class, 'resumen']);
    Route::get('dashboard/actividad-reciente', [DashboardController::class, 'actividadReciente']);
    Route::get('dashboard/radar', [DashboardController::class, 'radar']);
    Route::get('dashboard/ciclo-activo', [DashboardController::class, 'cicloActivo']);
    Route::get('dashboard/estado-pruebas', [DashboardController::class, 'estadoPruebas']);
    Route::get('dashboard/proyectos-recientes', [DashboardController::class, 'proyectosRecientes']);
});
