<?php

namespace App\Modulos\Usuarios\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UsuarioResource extends JsonResource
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
            'email' => $this->getEmail(),
            'activo' => $this->estaActivo(),
            'creado_el' => $this->getCreatedAt()?->format('Y-m-d H:i:s'),
            'actualizado_el' => $this->getUpdatedAt()?->format('Y-m-d H:i:s'),
        ];
    }
}
