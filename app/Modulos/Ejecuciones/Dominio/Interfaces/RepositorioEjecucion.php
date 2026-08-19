<?php

namespace App\Modulos\Ejecuciones\Dominio\Interfaces;

use App\Modulos\Ejecuciones\Dominio\Entidades\EjecucionCasoPrueba;

interface RepositorioEjecucion
{
    /**
     * @return EjecucionCasoPrueba[]
     */
    public function obtenerTodos(?int $cicloPruebaId = null, ?int $casoPruebaId = null, ?string $resultado = null): array;
    
    public function buscarPorId(int $id): ?EjecucionCasoPrueba;
    
    public function guardar(EjecucionCasoPrueba $ejecucion): EjecucionCasoPrueba;
    
    public function eliminar(int $id): void;
}
