<?php

namespace App\Modulos\Versiones\Providers;

use App\Modulos\Versiones\Dominio\Interfaces\RepositorioVersion;
use App\Modulos\Versiones\Infraestructura\Repositorios\RepositorioVersionEloquent;
use Illuminate\Support\ServiceProvider;

class VersionServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            RepositorioVersion::class,
            RepositorioVersionEloquent::class
        );
    }

    public function boot(): void
    {
        //
    }
}
