<?php

namespace App\Modulos\CasosPrueba\Dominio\Entidades;

class PasoCasoPrueba
{
    private ?int $id;
    private ?int $casoPruebaId;
    private int $orden;
    private string $descripcion;
    private ?string $resultadoEsperado;

    public function __construct(
        ?int $id,
        ?int $casoPruebaId,
        int $orden,
        string $descripcion,
        ?string $resultadoEsperado
    ) {
        $this->id = $id;
        $this->casoPruebaId = $casoPruebaId;
        $this->orden = $orden;
        $this->descripcion = $descripcion;
        $this->resultadoEsperado = $resultadoEsperado;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCasoPruebaId(): ?int
    {
        return $this->casoPruebaId;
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

    public function setCasoPruebaId(int $casoPruebaId): void
    {
        $this->casoPruebaId = $casoPruebaId;
    }
}
