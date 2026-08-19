<?php

namespace App\Modulos\Usuarios\Providers;

use App\Modulos\Usuarios\Dominio\Interfaces\RepositorioUsuario;
use App\Modulos\Usuarios\Infraestructura\Repositorios\RepositorioUsuarioEloquent;
use Illuminate\Support\ServiceProvider;

class UsuarioServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            RepositorioUsuario::class,
            RepositorioUsuarioEloquent::class
        );
    }

    public function boot(): void
    {
        //
    }
}
