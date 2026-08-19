<?php

namespace App\Modulos\Empresas\Aplicacion\CasosDeUso;

use App\Modulos\Empresas\Dominio\Excepciones\EmpresaNoEncontrada;
use App\Modulos\Empresas\Dominio\Interfaces\RepositorioEmpresa;

class EliminarEmpresa
{
    private RepositorioEmpresa $repositorio;

    public function __construct(RepositorioEmpresa $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * @throws EmpresaNoEncontrada
     */
    public function ejecutar(int $id): void
    {
        $empresa = $this->repositorio->buscarPorId($id);

        if (!$empresa) {
            throw new EmpresaNoEncontrada();
        }

        $this->repositorio->eliminar($id);
    }
}
