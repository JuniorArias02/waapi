<?php

namespace App\Modulos\Requerimientos\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RequerimientoResource extends JsonResource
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
            'sede_id' => $this->getSedeId(),
            'codigo' => $this->getCodigo(),
            'titulo' => $this->getTitulo(),
            'descripcion' => $this->getDescripcion(),
            'tipo' => $this->getTipo()->value,
            'prioridad' => $this->getPrioridad()->value,
            'estado' => $this->getEstado()->value,
            'solicitante' => $this->getSolicitante(),
            'fecha_solicitud' => $this->getFechaSolicitud()?->format('Y-m-d'),
            'fecha_resolucion' => $this->getFechaResolucion()?->format('Y-m-d'),
            'observaciones' => $this->getObservaciones(),
            'creado_el' => $this->getCreatedAt()?->format('Y-m-d H:i:s'),
            'actualizado_el' => $this->getUpdatedAt()?->format('Y-m-d H:i:s'),
        ];
    }
}
