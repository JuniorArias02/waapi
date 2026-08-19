<?php

namespace App\Modulos\Documentos\Dominio\Interfaces;

use App\Modulos\Documentos\Dominio\Entidades\Documento;

interface RepositorioDocumento
{
    /**
     * @return Documento[]
     */
    public function obtenerTodos(?int $proyectoId = null, ?int $cicloPruebaId = null, ?int $requerimientoId = null): array;
    
    public function buscarPorId(int $id): ?Documento;
    
    public function guardar(Documento $documento): Documento;
    
    public function eliminar(int $id): void;
}
