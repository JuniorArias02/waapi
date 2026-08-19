<?php

namespace App\Modulos\CasosPrueba\Aplicacion\CasosDeUso;

use App\Modulos\CasosPrueba\Dominio\Interfaces\RepositorioCasoPrueba;
use App\Modulos\CasosPrueba\Dominio\Entidades\CasoPrueba;

class ListarCasosPrueba
{
    private RepositorioCasoPrueba $repositorio;

    public function __construct(RepositorioCasoPrueba $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * @return CasoPrueba[]
     */
    public function ejecutar(?int $proyectoId = null, ?int $requerimientoId = null): array
    {
        return $this->repositorio->obtenerTodos($proyectoId, $requerimientoId);
    }
}
