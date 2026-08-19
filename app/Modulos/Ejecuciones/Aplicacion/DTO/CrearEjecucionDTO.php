<?php

namespace App\Modulos\Ejecuciones\Aplicacion\DTO;

use App\Modulos\Ejecuciones\Dominio\Enumeraciones\ResultadoEjecucion;
use DateTime;

class CrearEjecucionDTO
{
    private int $cicloPruebaId;
    private int $casoPruebaId;
    private ?int $sedeId;
    private ResultadoEjecucion $resultado;
    private ?string $observaciones;
    private DateTime $fechaEjecucion;
    private ?int $duracionSegundos;

    public function __construct(
        int $cicloPruebaId,
        int $casoPruebaId,
        ?int $sedeId,
        ResultadoEjecucion $resultado,
        ?string $observaciones,
        DateTime $fechaEjecucion,
        ?int $duracionSegundos
    ) {
        $this->cicloPruebaId = $cicloPruebaId;
        $this->casoPruebaId = $casoPruebaId;
        $this->sedeId = $sedeId;
        $this->resultado = $resultado;
        $this->observaciones = $observaciones;
        $this->fechaEjecucion = $fechaEjecucion;
        $this->duracionSegundos = $duracionSegundos;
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
}
