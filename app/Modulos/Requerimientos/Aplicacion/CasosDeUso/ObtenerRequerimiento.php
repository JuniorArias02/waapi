<?php

namespace App\Modulos\Requerimientos\Aplicacion\CasosDeUso;

use App\Modulos\Requerimientos\Dominio\Entidades\Requerimiento;
use App\Modulos\Requerimientos\Dominio\Excepciones\RequerimientoNoEncontrado;
use App\Modulos\Requerimientos\Dominio\Interfaces\RepositorioRequerimiento;

class ObtenerRequerimiento
{
    private RepositorioRequerimiento $repositorio;

    public function __construct(RepositorioRequerimiento $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * @throws RequerimientoNoEncontrado
     */
    public function ejecutar(int $id): Requerimiento
    {
        $requerimiento = $this->repositorio->buscarPorId($id);

        if (!$requerimiento) {
            throw new RequerimientoNoEncontrado();
        }

        return $requerimiento;
    }
}
