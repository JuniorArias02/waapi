<?php

namespace App\Modulos\Ejecuciones\Dominio\Entidades;

use App\Modulos\Ejecuciones\Dominio\Enumeraciones\ResultadoEjecucion;
use DateTime;

class EjecucionCasoPrueba
{
    private ?int $id;
    private int $cicloPruebaId;
    private int $casoPruebaId;
    private ?int $sedeId;
    private ResultadoEjecucion $resultado;
    private ?string $observaciones;
    private DateTime $fechaEjecucion;
    private ?int $duracionSegundos;
    private ?DateTime $createdAt;
    private ?DateTime $updatedAt;

    public function __construct(
        ?int $id,
        int $cicloPruebaId,
        int $casoPruebaId,
        ?int $sedeId,
        ResultadoEjecucion $resultado,
        ?string $observaciones,
        DateTime $fechaEjecucion,
        ?int $duracionSegundos,
        ?DateTime $createdAt = null,
        ?DateTime $updatedAt = null
    ) {
        $this->id = $id;
        $this->cicloPruebaId = $cicloPruebaId;
        $this->casoPruebaId = $casoPruebaId;
        $this->sedeId = $sedeId;
        $this->resultado = $resultado;
        $this->observaciones = $observaciones;
        $this->fechaEjecucion = $fechaEjecucion;
        $this->duracionSegundos = $duracionSegundos;
        $this->createdAt = $createdAt;
        $this->updatedAt = $updatedAt;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCicloPruebaId(): int
    {
        return $this->cicloPruebaId;
    }

    public function getCasoPruebaId(): int
    {
        return $this->casoPruebaId;
    }

    public function getSedeId(): ?int
    {
        return $this->sedeId;
    }

    public function getResultado(): ResultadoEjecucion
    {
        return $this->resultado;
    }

    public function getObservaciones(): ?string
    {
        return $this->observaciones;
    }

    public function getFechaEjecucion(): DateTime
    {
        return $this->fechaEjecucion;
    }

    public function getDuracionSegundos(): ?int
    {
        return $this->duracionSegundos;
    }

    public function getCreatedAt(): ?DateTime
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): ?DateTime
    {
        return $this->updatedAt;
    }

    public function actualizarDatos(
        ?int $sedeId,
        ResultadoEjecucion $resultado,
        ?string $observaciones,
        DateTime $fechaEjecucion,
        ?int $duracionSegundos
    ): void {
        $this->sedeId = $sedeId;
        $this->resultado = $resultado;
        $this->observaciones = $observaciones;
        $this->fechaEjecucion = $fechaEjecucion;
        $this->duracionSegundos = $duracionSegundos;
    }
}
