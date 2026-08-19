<?php

namespace App\Modulos\CiclosPrueba\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ActividadCicloResource extends JsonResource
{
    /**
     * @param Request $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->getId(),
            'ciclo_prueba_id' => $this->getCicloPruebaId(),
            'orden' => $this->getOrden(),
            'titulo' => $this->getTitulo(),
            'descripcion' => $this->getDescripcion(),
            'tipo' => $this->getTipo()?->value,
            'resultado' => $this->getResultado()?->value,
            'fecha_inicio' => $this->getFechaInicio()?->format('Y-m-d H:i:s'),
            'fecha_fin' => $this->getFechaFin()?->format('Y-m-d H:i:s'),
            'observaciones' => $this->getObservaciones(),
        ];
    }
}
