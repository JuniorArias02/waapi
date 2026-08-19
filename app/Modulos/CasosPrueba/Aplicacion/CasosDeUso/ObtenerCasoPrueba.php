<?php

namespace App\Modulos\CasosPrueba\Aplicacion\CasosDeUso;

use App\Modulos\CasosPrueba\Dominio\Entidades\CasoPrueba;
use App\Modulos\CasosPrueba\Dominio\Excepciones\CasoPruebaNoEncontrado;
use App\Modulos\CasosPrueba\Dominio\Interfaces\RepositorioCasoPrueba;

class ObtenerCasoPrueba
{
    private RepositorioCasoPrueba $repositorio;

    public function __construct(RepositorioCasoPrueba $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * @throws CasoPruebaNoEncontrado
     */
    public function ejecutar(int $id): CasoPrueba
    {
        $caso = $this->repositorio->buscarPorId($id);

        if (!$caso) {
            throw new CasoPruebaNoEncontrado();
        }

        return $caso;
    }
}
