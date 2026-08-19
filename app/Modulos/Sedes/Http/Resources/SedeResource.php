<?php

namespace App\Modulos\Sedes\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SedeResource extends JsonResource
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
            'codigo' => $this->getCodigo(),
            'direccion' => $this->getDireccion(),
            'ciudad' => $this->getCiudad(),
            'departamento' => $this->getDepartamento(),
            'contacto' => $this->getContacto(),
            'telefono' => $this->getTelefono(),
            'observaciones' => $this->getObservaciones(),
            'activo' => $this->isActivo(),
            'creado_el' => $this->getCreatedAt()?->format('Y-m-d H:i:s'),
            'actualizado_el' => $this->getUpdatedAt()?->format('Y-m-d H:i:s'),
        ];
    }
}
