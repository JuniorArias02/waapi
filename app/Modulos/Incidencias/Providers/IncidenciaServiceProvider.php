<?php

namespace App\Modulos\Incidencias\Providers;

use App\Modulos\Incidencias\Dominio\Interfaces\RepositorioIncidencia;
use App\Modulos\Incidencias\Infraestructura\Repositorios\RepositorioIncidenciaEloquent;
use Illuminate\Support\ServiceProvider;

class IncidenciaServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            RepositorioIncidencia::class,
            RepositorioIncidenciaEloquent::class
        );
    }

    public function boot(): void
    {
        //
    }
}
