<?php

namespace App\Modulos\Versiones\Aplicacion\CasosDeUso;

use App\Modulos\Versiones\Dominio\Entidades\Version;
use App\Modulos\Versiones\Dominio\Excepciones\VersionNoEncontrada;
use App\Modulos\Versiones\Dominio\Interfaces\RepositorioVersion;

class ObtenerVersion
{
    private RepositorioVersion $repositorio;

    public function __construct(RepositorioVersion $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * @throws VersionNoEncontrada
     */
    public function ejecutar(int $id): Version
    {
        $version = $this->repositorio->buscarPorId($id);

        if (!$version) {
            throw new VersionNoEncontrada();
        }

        return $version;
    }
}
