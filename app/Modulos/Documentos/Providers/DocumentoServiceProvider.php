<?php

namespace App\Modulos\Documentos\Providers;

use App\Modulos\Documentos\Dominio\Interfaces\RepositorioDocumento;
use App\Modulos\Documentos\Dominio\Interfaces\ServicioAlmacenamientoDocumento;
use App\Modulos\Documentos\Infraestructura\Repositorios\RepositorioDocumentoEloquent;
use App\Modulos\Documentos\Infraestructura\Servicios\AlmacenamientoDocumentoLocal;
use Illuminate\Support\ServiceProvider;

class DocumentoServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            RepositorioDocumento::class,
            RepositorioDocumentoEloquent::class
        );

        $this->app->bind(
            ServicioAlmacenamientoDocumento::class,
            function ($app) {
                // Almacenamos los documentos en el disco público por ahora
                // Si requieren ser privados en el futuro, se cambiaría a 'local'
                return new AlmacenamientoDocumentoLocal('public');
            }
        );
    }

    public function boot(): void
    {
        //
    }
}
