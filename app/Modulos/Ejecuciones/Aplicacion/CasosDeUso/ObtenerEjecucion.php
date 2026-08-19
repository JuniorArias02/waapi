<?php

namespace App\Modulos\Ejecuciones\Aplicacion\CasosDeUso;

use App\Modulos\Ejecuciones\Dominio\Entidades\EjecucionCasoPrueba;
use App\Modulos\Ejecuciones\Dominio\Excepciones\EjecucionNoEncontrada;
use App\Modulos\Ejecuciones\Dominio\Interfaces\RepositorioEjecucion;

class ObtenerEjecucion
{
    private RepositorioEjecucion $repositorio;

    public function __construct(RepositorioEjecucion $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * @throws EjecucionNoEncontrada
     */
    public function ejecutar(int $id): EjecucionCasoPrueba
    {
        $ejecucion = $this->repositorio->buscarPorId($id);

        if (!$ejecucion) {
            throw new EjecucionNoEncontrada();
        }

        return $ejecucion;
    }
}
