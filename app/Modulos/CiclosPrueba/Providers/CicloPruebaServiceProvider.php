<?php

namespace App\Modulos\CiclosPrueba\Providers;

use App\Modulos\CiclosPrueba\Dominio\Interfaces\RepositorioCicloPrueba;
use App\Modulos\CiclosPrueba\Infraestructura\Repositorios\RepositorioCicloPruebaEloquent;
use Illuminate\Support\ServiceProvider;

class CicloPruebaServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            RepositorioCicloPrueba::class,
            RepositorioCicloPruebaEloquent::class
        );
    }

    public function boot(): void
    {
        //
    }
}
