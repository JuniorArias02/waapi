<?php

namespace App\Modulos\Incidencias\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class IncidenciaResource extends JsonResource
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
            'caso_prueba_id' => $this->getCasoPruebaId(),
            'ejecucion_id' => $this->getEjecucionId(),
            'sede_id' => $this->getSedeId(),
            'codigo' => $this->getCodigo(),
            'titulo' => $this->getTitulo(),
            'descripcion' => $this->getDescripcion(),
            'pasos_reproduccion' => $this->getPasosReproduccion(),
            'resultado_esperado' => $this->getResultadoEsperado(),
            'resultado_obtenido' => $this->getResultadoObtenido(),
            'severidad' => $this->getSeveridad()->value,
            'prioridad' => $this->getPrioridad()->value,
            'estado' => $this->getEstado()->value,
            'fecha_reporte' => $this->getFechaReporte()->format('Y-m-d H:i:s'),
            'fecha_resolucion' => $this->getFechaResolucion()?->format('Y-m-d H:i:s'),
            'solucion_aplicada' => $this->getSolucionAplicada(),
            'observaciones' => $this->getObservaciones(),
            'etiquetas' => array_map(function ($etiqueta) {
                return $etiqueta->getNombre();
            }, $this->getEtiquetas()),
            'creado_el' => $this->getCreatedAt()?->format('Y-m-d H:i:s'),
            'actualizado_el' => $this->getUpdatedAt()?->format('Y-m-d H:i:s'),
        ];
    }
}
