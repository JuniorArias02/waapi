<?php

namespace App\Modulos\Dashboard\Aplicacion\CasosDeUso;

use App\Modulos\Dashboard\Aplicacion\DTO\ResumenDashboardDTO;
use App\Modulos\Dashboard\Dominio\Interfaces\RepositorioEstadisticas;

class ObtenerResumenGeneral
{
    private RepositorioEstadisticas $repositorio;

    public function __construct(RepositorioEstadisticas $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    public function ejecutar(): ResumenDashboardDTO
    {
        return new ResumenDashboardDTO(
            $this->repositorio->contarProyectosActivos(),
            $this->repositorio->contarRequerimientosPendientes(),
            $this->repositorio->contarCasosPrueba(),
            $this->repositorio->contarPruebasEjecutadas(),
            $this->repositorio->contarIncidenciasAbiertas(),
            $this->repositorio->contarIncidenciasCriticas()
        );
    }
}
