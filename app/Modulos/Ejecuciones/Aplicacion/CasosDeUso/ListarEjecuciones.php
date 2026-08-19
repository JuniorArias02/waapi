<?php

namespace App\Modulos\Ejecuciones\Aplicacion\CasosDeUso;

use App\Modulos\Ejecuciones\Dominio\Interfaces\RepositorioEjecucion;
use App\Modulos\Ejecuciones\Dominio\Entidades\EjecucionCasoPrueba;

class ListarEjecuciones
{
    private RepositorioEjecucion $repositorio;

    public function __construct(RepositorioEjecucion $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * @return EjecucionCasoPrueba[]
     */
    public function ejecutar(?int $cicloPruebaId = null, ?int $casoPruebaId = null, ?string $resultado = null): array
    {
        return $this->repositorio->obtenerTodos($cicloPruebaId, $casoPruebaId, $resultado);
    }
}
