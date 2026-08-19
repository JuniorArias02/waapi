<?php

namespace App\Modulos\CasosPrueba\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PasoCasoPruebaResource extends JsonResource
{
    /**
     * @param Request $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->getId(),
            'caso_prueba_id' => $this->getCasoPruebaId(),
            'orden' => $this->getOrden(),
            'descripcion' => $this->getDescripcion(),
            'resultado_esperado' => $this->getResultadoEsperado(),
        ];
    }
}
