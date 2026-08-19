<?php

namespace App\Modulos\Incidencias\Aplicacion\CasosDeUso;

use App\Modulos\Incidencias\Dominio\Interfaces\RepositorioIncidencia;
use App\Modulos\Incidencias\Dominio\Entidades\Incidencia;

class ListarIncidencias
{
    private RepositorioIncidencia $repositorio;

    public function __construct(RepositorioIncidencia $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * @return Incidencia[]
     */
    public function ejecutar(?int $proyectoId = null, ?int $ejecucionId = null, ?string $estado = null): array
    {
        return $this->repositorio->obtenerTodos($proyectoId, $ejecucionId, $estado);
    }
}
