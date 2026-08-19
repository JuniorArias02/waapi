<?php

namespace App\Modulos\Dashboard\Aplicacion\CasosDeUso;

use App\Modulos\Dashboard\Aplicacion\DTO\EstadoPruebasDTO;
use App\Modulos\Dashboard\Dominio\Interfaces\RepositorioEstadisticas;

class ObtenerEstadoPruebas
{
    private RepositorioEstadisticas $repositorio;

    public function __construct(RepositorioEstadisticas $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    public function ejecutar(): ?EstadoPruebasDTO
    {
        $datos = $this->repositorio->obtenerEstadoPruebas();
        
        if (!$datos) {
            return null;
        }

        return new EstadoPruebasDTO(
            $datos['numero_ciclo'],
            $datos['version'],
            $datos['pass'],
            $datos['fail'],
            $datos['blocked'],
            $datos['pendientes'],
            $datos['total_ejecutadas'],
            $datos['total_pruebas']
        );
    }
}
