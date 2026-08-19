<?php

namespace App\Modulos\CiclosPrueba\Dominio\Interfaces;

use App\Modulos\CiclosPrueba\Dominio\Entidades\CicloPrueba;

interface RepositorioCicloPrueba
{
    /**
     * @return CicloPrueba[]
     */
    public function obtenerTodos(?int $proyectoId = null, ?int $versionId = null): array;
    
    public function buscarPorId(int $id): ?CicloPrueba;
    
    /**
     * Guardado transaccional de CicloPrueba y ActividadCiclo
     */
    public function guardar(CicloPrueba $cicloPrueba): CicloPrueba;
    
    public function eliminar(int $id): void;
}
