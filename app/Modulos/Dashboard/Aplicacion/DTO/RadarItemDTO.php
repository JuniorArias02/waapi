<?php

namespace App\Modulos\Dashboard\Aplicacion\DTO;

class RadarItemDTO
{
    private string $idContexto;
    private string $tipo;
    private string $nivel; // Ej: 'CRÍTICO', 'ALTA', 'FAIL'

    public function __construct(
        string $idContexto,
        string $tipo,
        string $nivel
    ) {
        $this->idContexto = $idContexto;
        $this->tipo = $tipo;
        $this->nivel = $nivel;
    }

    public function toArray(): array
    {
        return [
            'id_contexto' => $this->idContexto,
            'tipo' => $this->tipo,
            'nivel' => $this->nivel,
        ];
    }
}
