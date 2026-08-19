<?php

namespace App\Modulos\Proyectos\Aplicacion\DTO;

class ProyectoListadoDTO
{
    public function __construct(
        public readonly int $id,
        public readonly string $nombre,
        public readonly string $estado,
        public readonly string $empresaNombre,
        public readonly ?string $empresaObservacion
    ) {}
}
