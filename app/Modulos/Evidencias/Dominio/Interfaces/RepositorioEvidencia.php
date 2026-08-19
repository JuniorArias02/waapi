<?php

namespace App\Modulos\Evidencias\Dominio\Interfaces;

use App\Modulos\Evidencias\Dominio\Entidades\Evidencia;

interface RepositorioEvidencia
{
    /**
     * @return Evidencia[]
     */
    public function obtenerTodos(
        ?int $proyectoId = null,
        ?int $incidenciaId = null,
        ?int $ejecucionId = null,
        ?int $actividadCicloId = null
    ): array;
    
    public function buscarPorId(int $id): ?Evidencia;
    
    public function guardar(Evidencia $evidencia): Evidencia;
    
    public function eliminar(int $id): void;
}
