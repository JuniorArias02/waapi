<?php

namespace App\Modulos\Sedes\Aplicacion\CasosDeUso;

use App\Modulos\Sedes\Dominio\Excepciones\SedeNoEncontrada;
use App\Modulos\Sedes\Dominio\Interfaces\RepositorioSede;

class EliminarSede
{
    private RepositorioSede $repositorio;

    public function __construct(RepositorioSede $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * @throws SedeNoEncontrada
     */
    public function ejecutar(int $id): void
    {
        $sede = $this->repositorio->buscarPorId($id);

        if (!$sede) {
            throw new SedeNoEncontrada();
        }

        $this->repositorio->eliminar($id);
    }
}
