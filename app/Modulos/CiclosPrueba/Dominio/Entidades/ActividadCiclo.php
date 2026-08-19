<?php

namespace App\Modulos\CiclosPrueba\Dominio\Entidades;

use App\Modulos\CiclosPrueba\Dominio\Enumeraciones\ResultadoActividadCiclo;
use App\Modulos\CiclosPrueba\Dominio\Enumeraciones\TipoActividadCiclo;
use DateTime;

class ActividadCiclo
{
    private ?int $id;
    private ?int $cicloPruebaId;
    private int $orden;
    private string $titulo;
    private ?string $descripcion;
    private ?TipoActividadCiclo $tipo;
    private ?ResultadoActividadCiclo $resultado;
    private ?DateTime $fechaInicio;
    private ?DateTime $fechaFin;
    private ?string $observaciones;

    public function __construct(
        ?int $id,
        ?int $cicloPruebaId,
        int $orden,
        string $titulo,
        ?string $descripcion,
        ?TipoActividadCiclo $tipo,
        ?ResultadoActividadCiclo $resultado,
        ?DateTime $fechaInicio,
        ?DateTime $fechaFin,
        ?string $observaciones
    ) {
        $this->id = $id;
        $this->cicloPruebaId = $cicloPruebaId;
        $this->orden = $orden;
        $this->titulo = $titulo;
        $this->descripcion = $descripcion;
        $this->tipo = $tipo;
        $this->resultado = $resultado;
        $this->fechaInicio = $fechaInicio;
        $this->fechaFin = $fechaFin;
        $this->observaciones = $observaciones;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCicloPruebaId(): ?int
    {
        return $this->cicloPruebaId;
    }

    public function getOrden(): int
    {
        return $this->orden;
    }

    public function getTitulo(): string
    {
        return $this->titulo;
    }

    public function getDescripcion(): ?string
    {
        return $this->descripcion;
    }

    public function getTipo(): ?TipoActividadCiclo
    {
        return $this->tipo;
    }

    public function getResultado(): ?ResultadoActividadCiclo
    {
        return $this->resultado;
    }

    public function getFechaInicio(): ?DateTime
    {
        return $this->fechaInicio;
    }

    public function getFechaFin(): ?DateTime
    {
        return $this->fechaFin;
    }

    public function getObservaciones(): ?string
    {
        return $this->observaciones;
    }
}
