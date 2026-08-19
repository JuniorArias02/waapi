<?php

namespace App\Modulos\Dashboard\Aplicacion\CasosDeUso;

use App\Modulos\Dashboard\Aplicacion\DTO\ProyectosRecientesDTO;
use App\Modulos\Dashboard\Dominio\Interfaces\RepositorioEstadisticas;

class ObtenerProyectosRecientes
{
    private RepositorioEstadisticas $repositorio;

    public function __construct(RepositorioEstadisticas $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    public function ejecutar(): ProyectosRecientesDTO
    {
        $datos = $this->repositorio->obtenerProyectosRecientes();
        
        return new ProyectosRecientesDTO(
            $datos['incidencias_abiertas'],
            $datos['incidencias_criticas'],
            $datos['requerimientos_totales'],
            $datos['requerimientos_pendientes'],
            $datos['casos_prueba_totales'],
            $datos['casos_prueba_ejecutados'],
            $datos['ultima_actividad_tiempo'],
            $datos['ultima_actividad_desc']
        );
    }
}
