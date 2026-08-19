<?php

namespace App\Modulos\Empresas\Providers;

use App\Modulos\Empresas\Dominio\Interfaces\RepositorioEmpresa;
use App\Modulos\Empresas\Infraestructura\Repositorios\RepositorioEmpresaEloquent;
use Illuminate\Support\ServiceProvider;

class EmpresaServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            RepositorioEmpresa::class,
            RepositorioEmpresaEloquent::class
        );
    }

    public function boot(): void
    {
        //
    }
}
