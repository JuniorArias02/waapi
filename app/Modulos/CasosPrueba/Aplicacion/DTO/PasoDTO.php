<?php

namespace App\Modulos\CasosPrueba\Aplicacion\DTO;

class PasoDTO
{
    private int $orden;
    private string $descripcion;
    private ?string $resultadoEsperado;

    public function __construct(
        int $orden,
        string $descripcion,
        ?string $resultadoEsperado = null
    ) {
        $this->orden = $orden;
        $this->descripcion = $descripcion;
        $this->resultadoEsperado = $resultadoEsperado;
    }

    public function getOrden(): int
    {
        return $this->orden;
    }

    public function getDescripcion(): string
    {
        return $this->descripcion;
    }

    public function getResultadoEsperado(): ?string
    {
        return $this->resultadoEsperado;
    }
}
