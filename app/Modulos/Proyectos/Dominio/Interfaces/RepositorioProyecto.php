<?php

namespace App\Modulos\Proyectos\Dominio\Interfaces;

use App\Modulos\Proyectos\Dominio\Entidades\Proyecto;

interface RepositorioProyecto
{
    /**
     * @return Proyecto[]
     */
    public function obtenerTodos(array $filtros = []): array;
    
    public function buscarPorId(int $id): ?Proyecto;
    
    public function existeCodigoEnEmpresa(int $empresaId, string $codigo, ?int $excluirProyectoId = null): bool;
    
    public function guardar(Proyecto $proyecto): Proyecto;
    
    public function eliminar(int $id): void;
}
