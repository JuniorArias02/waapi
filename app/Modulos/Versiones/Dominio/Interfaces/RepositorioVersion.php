<?php

namespace App\Modulos\Versiones\Dominio\Interfaces;

use App\Modulos\Versiones\Dominio\Entidades\Version;

interface RepositorioVersion
{
    /**
     * @return Version[]
     */
    public function obtenerTodas(?int $proyectoId = null): array;
    
    public function buscarPorId(int $id): ?Version;
    
    public function existeVersionEnProyecto(int $proyectoId, string $version, ?int $excluirVersionId = null): bool;
    
    public function guardar(Version $versionObj): Version;
    
    public function eliminar(int $id): void;
}
