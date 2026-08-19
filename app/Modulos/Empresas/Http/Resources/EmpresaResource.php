<?php

namespace App\Modulos\Empresas\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EmpresaResource extends JsonResource
{
    /**
     * @param Request $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->getId(),
            'nombre' => $this->getNombre(),
            'identificacion' => $this->getIdentificacion(),
            'contacto' => $this->getContacto(),
            'email' => $this->getEmail(),
            'telefono' => $this->getTelefono(),
            'observaciones' => $this->getObservaciones(),
            'activo' => $this->estaActiva(),
            'creado_el' => $this->getCreatedAt()?->format('Y-m-d H:i:s'),
            'actualizado_el' => $this->getUpdatedAt()?->format('Y-m-d H:i:s'),
        ];
    }
}
