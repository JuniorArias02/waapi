<?php

namespace App\Modulos\Dashboard\Aplicacion\CasosDeUso;

use App\Modulos\Dashboard\Aplicacion\DTO\ActividadDTO;
use App\Modulos\Dashboard\Dominio\Interfaces\RepositorioEstadisticas;

class ObtenerActividadReciente
{
    private RepositorioEstadisticas $repositorio;

    public function __construct(RepositorioEstadisticas $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * @return ActividadDTO[]
     */
    public function ejecutar(int $limite = 5): array
    {
        $actividadesBrutas = $this->repositorio->obtenerActividadReciente($limite);
        
        $actividades = [];
        foreach ($actividadesBrutas as $item) {
            $actividades[] = new ActividadDTO(
                $item['id_contexto'],
                $item['titulo'],
                $item['descripcion'],
                $item['fecha'],
                $item['tipo']
            );
        }

        return $actividades;
    }
}
