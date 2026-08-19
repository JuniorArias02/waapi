<?php

namespace App\Modulos\Empresas\Dominio\Interfaces;

use App\Modulos\Empresas\Dominio\Entidades\Empresa;

interface RepositorioEmpresa
{
    /**
     * @return Empresa[]
     */
    public function obtenerTodas(): array;
    
    public function buscarPorId(int $id): ?Empresa;
    
    public function guardar(Empresa $empresa): Empresa;
    
    public function eliminar(int $id): void;
}
