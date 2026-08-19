<?php

namespace App\Modulos\Sedes\Aplicacion\CasosDeUso;

use App\Modulos\Sedes\Dominio\Entidades\Sede;
use App\Modulos\Sedes\Dominio\Excepciones\SedeNoEncontrada;
use App\Modulos\Sedes\Dominio\Interfaces\RepositorioSede;

class ObtenerSede
{
    private RepositorioSede $repositorio;

    public function __construct(RepositorioSede $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * @throws SedeNoEncontrada
     */
    public function ejecutar(int $id): Sede
    {
        $sede = $this->repositorio->buscarPorId($id);

        if (!$sede) {
            throw new SedeNoEncontrada();
        }

        return $sede;
    }
}
