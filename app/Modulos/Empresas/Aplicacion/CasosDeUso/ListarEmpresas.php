<?php

namespace App\Modulos\Empresas\Aplicacion\CasosDeUso;

use App\Modulos\Empresas\Dominio\Interfaces\RepositorioEmpresa;
use App\Modulos\Empresas\Dominio\Entidades\Empresa;

class ListarEmpresas
{
    private RepositorioEmpresa $repositorio;

    public function __construct(RepositorioEmpresa $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * @return Empresa[]
     */
    public function ejecutar(): array
    {
        return $this->repositorio->obtenerTodas();
    }
}
