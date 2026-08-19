<?php

namespace App\Modulos\CasosPrueba\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CasoPruebaResource extends JsonResource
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
            'requerimiento_id' => $this->getRequerimientoId(),
            'codigo' => $this->getCodigo(),
            'titulo' => $this->getTitulo(),
            'descripcion' => $this->getDescripcion(),
            'precondiciones' => $this->getPrecondiciones(),
            'resultado_esperado' => $this->getResultadoEsperado(),
            'prioridad' => $this->getPrioridad()?->value,
            'tipo' => $this->getTipo()?->value,
            'estado' => $this->getEstado()->value,
            'pasos' => PasoCasoPruebaResource::collection($this->getPasos()),
            'creado_el' => $this->getCreatedAt()?->format('Y-m-d H:i:s'),
            'actualizado_el' => $this->getUpdatedAt()?->format('Y-m-d H:i:s'),
        ];
    }
}
