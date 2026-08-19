<?php

namespace App\Modulos\Evidencias\Aplicacion\CasosDeUso;

use App\Modulos\Evidencias\Dominio\Interfaces\RepositorioEvidencia;
use App\Modulos\Evidencias\Dominio\Entidades\Evidencia;

class ListarEvidencias
{
    private RepositorioEvidencia $repositorio;

    public function __construct(RepositorioEvidencia $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * @return Evidencia[]
     */
    public function ejecutar(
        ?int $proyectoId = null,
        ?int $incidenciaId = null,
        ?int $ejecucionId = null,
        ?int $actividadCicloId = null
    ): array {
        return $this->repositorio->obtenerTodos(
            $proyectoId,
            $incidenciaId,
            $ejecucionId,
            $actividadCicloId
        );
    }
}
