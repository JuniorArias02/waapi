<?php

use App\Modulos\Empresas\Providers\EmpresaServiceProvider;
use App\Modulos\Proyectos\Providers\ProyectoServiceProvider;
use App\Modulos\Requerimientos\Providers\RequerimientoServiceProvider;
use App\Modulos\Sedes\Providers\SedeServiceProvider;
use App\Modulos\Usuarios\Providers\UsuarioServiceProvider;
use App\Modulos\Versiones\Providers\VersionServiceProvider;
use App\Providers\AppServiceProvider;
use App\Modulos\CasosPrueba\Providers\CasoPruebaServiceProvider;
use App\Modulos\CiclosPrueba\Providers\CicloPruebaServiceProvider;
use App\Modulos\Ejecuciones\Providers\EjecucionServiceProvider;
use App\Modulos\Incidencias\Providers\IncidenciaServiceProvider;
use App\Modulos\Evidencias\Providers\EvidenciaServiceProvider;
use App\Modulos\Documentos\Providers\DocumentoServiceProvider;
use App\Modulos\Dashboard\Providers\DashboardServiceProvider;

return [
    AppServiceProvider::class,
    UsuarioServiceProvider::class,
    EmpresaServiceProvider::class,
    ProyectoServiceProvider::class,
    RequerimientoServiceProvider::class,
    SedeServiceProvider::class,
    VersionServiceProvider::class,
    CasoPruebaServiceProvider::class,
    CicloPruebaServiceProvider::class,
    EjecucionServiceProvider::class,
    IncidenciaServiceProvider::class,
    EvidenciaServiceProvider::class,
    DocumentoServiceProvider::class,
    DashboardServiceProvider::class,
];
