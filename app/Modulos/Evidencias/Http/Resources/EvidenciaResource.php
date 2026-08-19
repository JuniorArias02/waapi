<?php

namespace App\Modulos\Evidencias\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class EvidenciaResource extends JsonResource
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
            'incidencia_id' => $this->getIncidenciaId(),
            'ejecucion_id' => $this->getEjecucionId(),
            'actividad_ciclo_id' => $this->getActividadCicloId(),
            'nombre' => $this->getNombre(),
            'nombre_original' => $this->getNombreOriginal(),
            // Genera la URL pública para consumir el archivo directamente
            'url' => Storage::disk('public')->url($this->getRuta()),
            'ruta_interna' => $this->getRuta(),
            'tipo' => $this->getTipo(),
            'extension' => $this->getExtension(),
            'tamano_bytes' => $this->getTamanoBytes(),
            'descripcion' => $this->getDescripcion(),
            'subido_el' => $this->getCreatedAt()?->format('Y-m-d H:i:s'),
        ];
    }
}
