<?php

namespace App\Modulos\Requerimientos\Providers;

use App\Modulos\Requerimientos\Dominio\Interfaces\RepositorioRequerimiento;
use App\Modulos\Requerimientos\Infraestructura\Repositorios\RepositorioRequerimientoEloquent;
use Illuminate\Support\ServiceProvider;

class RequerimientoServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            RepositorioRequerimiento::class,
            RepositorioRequerimientoEloquent::class
        );
    }

    public function boot(): void
    {
        //
    }
}
