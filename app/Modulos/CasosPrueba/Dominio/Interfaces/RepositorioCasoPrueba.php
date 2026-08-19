<?php

namespace App\Modulos\CasosPrueba\Dominio\Interfaces;

use App\Modulos\CasosPrueba\Dominio\Entidades\CasoPrueba;

interface RepositorioCasoPrueba
{
    /**
     * @return CasoPrueba[]
     */
    public function obtenerTodos(?int $proyectoId = null, ?int $requerimientoId = null, ?int $versionId = null): array;
    
    public function buscarPorId(int $id): ?CasoPrueba;
    
    public function existeCodigoEnProyecto(int $proyectoId, string $codigo, ?int $excluirCasoPruebaId = null): bool;
    
    /**
     * Este método debe guardar tanto el CasoPrueba como sus Pasos anidados (PasoCasoPrueba)
     * de manera transaccional.
     */
    public function guardar(CasoPrueba $casoPrueba): CasoPrueba;
    
    public function eliminar(int $id): void;
}
