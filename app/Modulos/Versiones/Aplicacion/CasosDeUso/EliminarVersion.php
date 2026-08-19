<?php

namespace App\Modulos\Versiones\Aplicacion\CasosDeUso;

use App\Modulos\Versiones\Dominio\Excepciones\VersionNoEncontrada;
use App\Modulos\Versiones\Dominio\Interfaces\RepositorioVersion;

class EliminarVersion
{
    private RepositorioVersion $repositorio;

    public function __construct(RepositorioVersion $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * @throws VersionNoEncontrada
     */
    public function ejecutar(int $id): void
    {
        $version = $this->repositorio->buscarPorId($id);

        if (!$version) {
            throw new VersionNoEncontrada();
        }

        $this->repositorio->eliminar($id);
    }
}
