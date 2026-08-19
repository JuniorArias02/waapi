<?php

namespace App\Modulos\Incidencias\Dominio\Interfaces;

use App\Modulos\Incidencias\Dominio\Entidades\Incidencia;

interface RepositorioIncidencia
{
    /**
     * @return Incidencia[]
     */
    public function obtenerTodos(?int $proyectoId = null, ?int $ejecucionId = null, ?string $estado = null): array;
    
    public function buscarPorId(int $id): ?Incidencia;
    
    /**
     * @param Incidencia $incidencia
     * @param string[] $nombresEtiquetas Nombres de las etiquetas a vincular
     * @return Incidencia
     */
    public function guardar(Incidencia $incidencia, array $nombresEtiquetas): Incidencia;
    
    public function eliminar(int $id): void;
    
    public function existeCodigoEnProyecto(string $codigo, int $proyectoId, ?int $excluirId = null): bool;
}
