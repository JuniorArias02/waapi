<?php

namespace App\Modulos\Sedes\Dominio\Interfaces;

use App\Modulos\Sedes\Dominio\Entidades\Sede;

interface RepositorioSede
{
    /**
     * @return Sede[]
     */
    public function obtenerTodas(?int $proyectoId = null): array;
    
    public function buscarPorId(int $id): ?Sede;
    
    public function existeCodigoEnProyecto(int $proyectoId, string $codigo, ?int $excluirSedeId = null): bool;
    
    public function guardar(Sede $sede): Sede;
    
    public function eliminar(int $id): void;
}
