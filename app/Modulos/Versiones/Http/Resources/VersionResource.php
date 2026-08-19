<?php

namespace App\Modulos\Versiones\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VersionResource extends JsonResource
{
    /**
     * @param Request $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->getId(),
            'proyecto_id' => $this->getProyectoId(),
            'nombre' => $this->getNombre(),
            'version' => $this->getVersion(),
            'descripcion' => $this->getDescripcion(),
            'fecha_lanzamiento' => $this->getFechaLanzamiento()?->format('Y-m-d'),
            'estado' => $this->getEstado()->value,
            'observaciones' => $this->getObservaciones(),
            'creado_el' => $this->getCreatedAt()?->format('Y-m-d H:i:s'),
            'actualizado_el' => $this->getUpdatedAt()?->format('Y-m-d H:i:s'),
        ];
    }
}
