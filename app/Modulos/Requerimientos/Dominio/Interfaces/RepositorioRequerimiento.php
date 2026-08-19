<?php

namespace App\Modulos\Requerimientos\Dominio\Interfaces;

use App\Modulos\Requerimientos\Dominio\Entidades\Requerimiento;

interface RepositorioRequerimiento
{
    /**
     * @return Requerimiento[]
     */
    public function obtenerTodos(?int $proyectoId = null, ?int $versionId = null): array;
    
    public function buscarPorId(int $id): ?Requerimiento;
    
    public function existeCodigoEnProyecto(int $proyectoId, string $codigo, ?int $excluirRequerimientoId = null): bool;
    
    public function guardar(Requerimiento $requerimiento): Requerimiento;
    
    public function eliminar(int $id): void;
}
