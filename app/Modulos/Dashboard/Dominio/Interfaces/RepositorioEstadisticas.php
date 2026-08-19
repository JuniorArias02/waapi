<?php

namespace App\Modulos\Dashboard\Dominio\Interfaces;

interface RepositorioEstadisticas
{
    public function contarProyectosActivos(): int;
    
    public function contarRequerimientosPendientes(): int;
    
    public function contarCasosPrueba(): int;
    
    public function contarPruebasEjecutadas(): int;
    
    public function contarIncidenciasAbiertas(): int;
    
    public function contarIncidenciasCriticas(): int;

    public function obtenerActividadReciente(int $limite = 5): array;

    public function obtenerRadarQA(int $limite = 5): array;

    public function obtenerCicloActivo(): ?array;

    public function obtenerEstadoPruebas(): ?array;

    public function obtenerProyectosRecientes(): array;

    public function obtenerResumenVersion(int $versionId, int $proyectoId): array;
}
