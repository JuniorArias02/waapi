<?php

namespace App\Modulos\Ejecuciones\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EjecucionResource extends JsonResource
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
            'caso_prueba_id' => $this->getCasoPruebaId(),
            'sede_id' => $this->getSedeId(),
            'resultado' => $this->getResultado()->value,
            'observaciones' => $this->getObservaciones(),
            'fecha_ejecucion' => $this->getFechaEjecucion()->format('Y-m-d H:i:s'),
            'duracion_segundos' => $this->getDuracionSegundos(),
            'creado_el' => $this->getCreatedAt()?->format('Y-m-d H:i:s'),
            'actualizado_el' => $this->getUpdatedAt()?->format('Y-m-d H:i:s'),
        ];
    }
}
