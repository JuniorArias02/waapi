<?php

namespace App\Modulos\Dashboard\Aplicacion\CasosDeUso;

use App\Modulos\Dashboard\Aplicacion\DTO\CicloActivoDTO;
use App\Modulos\Dashboard\Dominio\Interfaces\RepositorioEstadisticas;

class ObtenerCicloActivo
{
    private RepositorioEstadisticas $repositorio;

    public function __construct(RepositorioEstadisticas $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    public function ejecutar(): ?CicloActivoDTO
    {
        $datos = $this->repositorio->obtenerCicloActivo();
        
        if (!$datos) {
            return null;
        }

        return new CicloActivoDTO(
            $datos['numero'],
            $datos['nombre'],
            $datos['version'],
            $datos['descripcion'],
            $datos['total_pruebas'],
            $datos['ejecutadas']
        );
    }
}
