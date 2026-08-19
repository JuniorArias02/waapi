<?php

namespace App\Modulos\CiclosPrueba\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CicloPruebaResource extends JsonResource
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
            'version_id' => $this->getVersionId(),
            'nombre' => $this->getNombre(),
            'descripcion' => $this->getDescripcion(),
            'tipo' => $this->getTipo()?->value,
            'estado' => $this->getEstado()->value,
            'fecha_inicio' => $this->getFechaInicio()?->format('Y-m-d H:i:s'),
            'fecha_fin' => $this->getFechaFin()?->format('Y-m-d H:i:s'),
            'objetivo' => $this->getObjetivo(),
            'alcance' => $this->getAlcance(),
            'conclusion' => $this->getConclusion(),
            'observaciones' => $this->getObservaciones(),
            'actividades' => ActividadCicloResource::collection($this->getActividades()),
            'creado_el' => $this->getCreatedAt()?->format('Y-m-d H:i:s'),
            'actualizado_el' => $this->getUpdatedAt()?->format('Y-m-d H:i:s'),
        ];
    }
}
