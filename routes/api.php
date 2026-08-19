<?php

use Illuminate\Support\Facades\Route;

// Cargar dinámicamente las rutas de todos los módulos
$modulos = glob(app_path('Modulos/*/Routes/api.php'));

foreach ($modulos as $ruta) {
    require $ruta;
}
