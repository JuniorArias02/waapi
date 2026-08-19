<?php

namespace App\Modulos\Proyectos\Providers;

use App\Modulos\Proyectos\Dominio\Interfaces\RepositorioProyecto;
use App\Modulos\Proyectos\Infraestructura\Repositorios\RepositorioProyectoEloquent;
use Illuminate\Support\ServiceProvider;

class ProyectoServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            RepositorioProyecto::class,
            RepositorioProyectoEloquent::class
        );
    }

    public function boot(): void
    {
        //
    }
}
