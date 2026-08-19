<?php

namespace App\Modulos\Ejecuciones\Aplicacion\CasosDeUso;

use App\Modulos\Ejecuciones\Dominio\Excepciones\EjecucionNoEncontrada;
use App\Modulos\Ejecuciones\Dominio\Interfaces\RepositorioEjecucion;

class EliminarEjecucion
{
    private RepositorioEjecucion $repositorio;

    public function __construct(RepositorioEjecucion $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * @throws EjecucionNoEncontrada
     */
    public function ejecutar(int $id): void
    {
        $ejecucion = $this->repositorio->buscarPorId($id);

        if (!$ejecucion) {
            throw new EjecucionNoEncontrada();
        }

        $this->repositorio->eliminar($id);
    }
}
