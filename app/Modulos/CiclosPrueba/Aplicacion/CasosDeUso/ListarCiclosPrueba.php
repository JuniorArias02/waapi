<?php

namespace App\Modulos\CiclosPrueba\Aplicacion\CasosDeUso;

use App\Modulos\CiclosPrueba\Dominio\Interfaces\RepositorioCicloPrueba;
use App\Modulos\CiclosPrueba\Dominio\Entidades\CicloPrueba;

class ListarCiclosPrueba
{
    private RepositorioCicloPrueba $repositorio;

    public function __construct(RepositorioCicloPrueba $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * @return CicloPrueba[]
     */
    public function ejecutar(?int $proyectoId = null, ?int $versionId = null): array
    {
        return $this->repositorio->obtenerTodos($proyectoId, $versionId);
    }
}
