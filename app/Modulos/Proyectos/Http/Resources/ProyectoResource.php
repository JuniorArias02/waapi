<?php

namespace App\Modulos\Proyectos\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProyectoResource extends JsonResource
{
    /**
     * @param Request $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->getId(),
            'empresa_id' => $this->getEmpresaId(),
            'nombre' => $this->getNombre(),
            'codigo' => $this->getCodigo(),
            'descripcion' => $this->getDescripcion(),
            'tipo' => $this->getTipo(),
            'estado' => $this->getEstado()->value,
            'fecha_inicio' => $this->getFechaInicio()?->format('Y-m-d'),
            'fecha_fin' => $this->getFechaFin()?->format('Y-m-d'),
            'observaciones' => $this->getObservaciones(),
            'creado_el' => $this->getCreatedAt()?->format('Y-m-d H:i:s'),
            'actualizado_el' => $this->getUpdatedAt()?->format('Y-m-d H:i:s'),
        ];
    }
}
