<?php

namespace App\Modulos\Sedes\Providers;

use App\Modulos\Sedes\Dominio\Interfaces\RepositorioSede;
use App\Modulos\Sedes\Infraestructura\Repositorios\RepositorioSedeEloquent;
use Illuminate\Support\ServiceProvider;

class SedeServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            RepositorioSede::class,
            RepositorioSedeEloquent::class
        );
    }

    public function boot(): void
    {
        //
    }
}
