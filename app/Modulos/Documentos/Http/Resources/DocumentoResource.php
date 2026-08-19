<?php

namespace App\Modulos\Documentos\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class DocumentoResource extends JsonResource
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
            'ciclo_prueba_id' => $this->getCicloPruebaId(),
            'requerimiento_id' => $this->getRequerimientoId(),
            'tipo' => $this->getTipo()->value,
            'nombre' => $this->getNombre(),
            'descripcion' => $this->getDescripcion(),
            // Genera la URL pública para consumir el archivo directamente
            'url' => Storage::disk('public')->url($this->getRuta()),
            'ruta_interna' => $this->getRuta(),
            'formato' => $this->getFormato(),
            'fecha_generacion' => $this->getFechaGeneracion()->format('Y-m-d H:i:s'),
            'subido_el' => $this->getCreatedAt()?->format('Y-m-d H:i:s'),
        ];
    }
}
