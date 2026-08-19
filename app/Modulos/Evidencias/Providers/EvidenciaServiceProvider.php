<?php

namespace App\Modulos\Evidencias\Providers;

use App\Modulos\Evidencias\Dominio\Interfaces\RepositorioEvidencia;
use App\Modulos\Evidencias\Dominio\Interfaces\ServicioAlmacenamiento;
use App\Modulos\Evidencias\Infraestructura\Repositorios\RepositorioEvidenciaEloquent;
use App\Modulos\Evidencias\Infraestructura\Servicios\AlmacenamientoLocalLaravel;
use Illuminate\Support\ServiceProvider;

class EvidenciaServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            RepositorioEvidencia::class,
            RepositorioEvidenciaEloquent::class
        );

        $this->app->bind(
            ServicioAlmacenamiento::class,
            function ($app) {
                return new AlmacenamientoLocalLaravel('public');
            }
        );
    }

    public function boot(): void
    {
        //
    }
}
