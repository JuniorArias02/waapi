<?php

namespace App\Modulos\Versiones\Aplicacion\CasosDeUso;

use App\Modulos\Versiones\Dominio\Interfaces\RepositorioVersion;
use App\Modulos\Versiones\Dominio\Entidades\Version;

class ListarVersiones
{
    private RepositorioVersion $repositorio;

    public function __construct(RepositorioVersion $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * @return Version[]
     */
    public function ejecutar(?int $proyectoId = null): array
    {
        return $this->repositorio->obtenerTodas($proyectoId);
    }
}
