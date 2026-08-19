<?php

namespace App\Modulos\Dashboard\Aplicacion\CasosDeUso;

use App\Modulos\Dashboard\Aplicacion\DTO\RadarItemDTO;
use App\Modulos\Dashboard\Dominio\Interfaces\RepositorioEstadisticas;

class ObtenerRadarQA
{
    private RepositorioEstadisticas $repositorio;

    public function __construct(RepositorioEstadisticas $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * @return RadarItemDTO[]
     */
    public function ejecutar(int $limite = 5): array
    {
        $itemsBrutos = $this->repositorio->obtenerRadarQA($limite);
        
        $radar = [];
        foreach ($itemsBrutos as $item) {
            $radar[] = new RadarItemDTO(
                $item['id_contexto'],
                $item['tipo'],
                $item['nivel']
            );
        }

        return $radar;
    }
}
