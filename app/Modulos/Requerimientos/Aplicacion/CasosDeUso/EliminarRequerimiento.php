<?php

namespace App\Modulos\Requerimientos\Aplicacion\CasosDeUso;

use App\Modulos\Requerimientos\Dominio\Excepciones\RequerimientoNoEncontrado;
use App\Modulos\Requerimientos\Dominio\Interfaces\RepositorioRequerimiento;

class EliminarRequerimiento
{
    private RepositorioRequerimiento $repositorio;

    public function __construct(RepositorioRequerimiento $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * @throws RequerimientoNoEncontrado
     */
    public function ejecutar(int $id): void
    {
        $requerimiento = $this->repositorio->buscarPorId($id);

        if (!$requerimiento) {
            throw new RequerimientoNoEncontrado();
        }

        $this->repositorio->eliminar($id);
    }
}
