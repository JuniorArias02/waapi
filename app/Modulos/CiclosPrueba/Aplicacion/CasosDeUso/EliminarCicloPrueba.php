<?php

namespace App\Modulos\CiclosPrueba\Aplicacion\CasosDeUso;

use App\Modulos\CiclosPrueba\Dominio\Excepciones\CicloPruebaNoEncontrado;
use App\Modulos\CiclosPrueba\Dominio\Interfaces\RepositorioCicloPrueba;

class EliminarCicloPrueba
{
    private RepositorioCicloPrueba $repositorio;

    public function __construct(RepositorioCicloPrueba $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * @throws CicloPruebaNoEncontrado
     */
    public function ejecutar(int $id): void
    {
        $ciclo = $this->repositorio->buscarPorId($id);

        if (!$ciclo) {
            throw new CicloPruebaNoEncontrado();
        }

        $this->repositorio->eliminar($id);
    }
}
