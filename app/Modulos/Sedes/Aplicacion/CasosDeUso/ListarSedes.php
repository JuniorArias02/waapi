<?php

namespace App\Modulos\Sedes\Aplicacion\CasosDeUso;

use App\Modulos\Sedes\Dominio\Interfaces\RepositorioSede;
use App\Modulos\Sedes\Dominio\Entidades\Sede;

class ListarSedes
{
    private RepositorioSede $repositorio;

    public function __construct(RepositorioSede $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * @return Sede[]
     */
    public function ejecutar(?int $proyectoId = null): array
    {
        return $this->repositorio->obtenerTodas($proyectoId);
    }
}
