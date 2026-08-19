<?php

namespace App\Modulos\CiclosPrueba\Aplicacion\CasosDeUso;

use App\Modulos\CiclosPrueba\Dominio\Entidades\CicloPrueba;
use App\Modulos\CiclosPrueba\Dominio\Excepciones\CicloPruebaNoEncontrado;
use App\Modulos\CiclosPrueba\Dominio\Interfaces\RepositorioCicloPrueba;

class ObtenerCicloPrueba
{
    private RepositorioCicloPrueba $repositorio;

    public function __construct(RepositorioCicloPrueba $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * @throws CicloPruebaNoEncontrado
     */
    public function ejecutar(int $id): CicloPrueba
    {
        $ciclo = $this->repositorio->buscarPorId($id);

        if (!$ciclo) {
            throw new CicloPruebaNoEncontrado();
        }

        return $ciclo;
    }
}
