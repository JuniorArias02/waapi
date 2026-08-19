<?php

namespace App\Modulos\Ejecuciones\Aplicacion\DTO;

use App\Modulos\Ejecuciones\Dominio\Enumeraciones\ResultadoEjecucion;
use DateTime;

class ActualizarEjecucionDTO
{
    private int $id;
    private ?int $sedeId;
    private ResultadoEjecucion $resultado;
    private ?string $observaciones;
    private DateTime $fechaEjecucion;
    private ?int $duracionSegundos;

    public function __construct(
        int $id,
        ?int $sedeId,
        ResultadoEjecucion $resultado,
        ?string $observaciones,
        DateTime $fechaEjecucion,
        ?int $duracionSegundos
    ) {
        $this->id = $id;
        $this->sedeId = $sedeId;
        $this->resultado = $resultado;
        $this->observaciones = $observaciones;
        $this->fechaEjecucion = $fechaEjecucion;
        $this->duracionSegundos = $duracionSegundos;
    }

    public function getId(): int
    {
        return $this->id;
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
}
