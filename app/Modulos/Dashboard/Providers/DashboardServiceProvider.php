<?php

namespace App\Modulos\Dashboard\Providers;

use App\Modulos\Dashboard\Dominio\Interfaces\RepositorioEstadisticas;
use App\Modulos\Dashboard\Infraestructura\Repositorios\RepositorioEstadisticasEloquent;
use Illuminate\Support\ServiceProvider;

class DashboardServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            RepositorioEstadisticas::class,
            RepositorioEstadisticasEloquent::class
        );
    }

    public function boot(): void
    {
        //
    }
}
