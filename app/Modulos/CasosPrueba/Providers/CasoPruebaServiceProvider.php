<?php

namespace App\Modulos\CasosPrueba\Providers;

use App\Modulos\CasosPrueba\Dominio\Interfaces\RepositorioCasoPrueba;
use App\Modulos\CasosPrueba\Infraestructura\Repositorios\RepositorioCasoPruebaEloquent;
use Illuminate\Support\ServiceProvider;

class CasoPruebaServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            RepositorioCasoPrueba::class,
            RepositorioCasoPruebaEloquent::class
        );
    }

    public function boot(): void
    {
        //
    }
}
