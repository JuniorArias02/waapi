<?php

namespace App\Modulos\Requerimientos\Aplicacion\CasosDeUso;

use App\Modulos\Requerimientos\Dominio\Interfaces\RepositorioRequerimiento;
use App\Modulos\Requerimientos\Dominio\Entidades\Requerimiento;

class ListarRequerimientos
{
    private RepositorioRequerimiento $repositorio;

    public function __construct(RepositorioRequerimiento $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * @return Requerimiento[]
     */
    public function ejecutar(?int $proyectoId = null, ?int $versionId = null): array
    {
        return $this->repositorio->obtenerTodos($proyectoId, $versionId);
    }
}
