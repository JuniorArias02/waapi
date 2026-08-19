<?php

namespace App\Modulos\Ejecuciones\Providers;

use App\Modulos\Ejecuciones\Dominio\Interfaces\RepositorioEjecucion;
use App\Modulos\Ejecuciones\Infraestructura\Repositorios\RepositorioEjecucionEloquent;
use Illuminate\Support\ServiceProvider;

class EjecucionServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            RepositorioEjecucion::class,
            RepositorioEjecucionEloquent::class
        );
    }

    public function boot(): void
    {
        //
    }
}
