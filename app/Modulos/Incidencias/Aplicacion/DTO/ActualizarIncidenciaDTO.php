<?php

namespace App\Modulos\Incidencias\Aplicacion\DTO;

use App\Modulos\Incidencias\Dominio\Enumeraciones\EstadoIncidencia;
use App\Modulos\Incidencias\Dominio\Enumeraciones\PrioridadIncidencia;
use App\Modulos\Incidencias\Dominio\Enumeraciones\SeveridadIncidencia;
use DateTime;

class ActualizarIncidenciaDTO
{
    private int $id;
    private string $titulo;
    private string $descripcion;
    private ?string $pasosReproduccion;
    private ?string $resultadoEsperado;
    private ?string $resultadoObtenido;
    private SeveridadIncidencia $severidad;
    private PrioridadIncidencia $prioridad;
    private EstadoIncidencia $estado;
    private ?DateTime $fechaResolucion;
    private ?string $solucionAplicada;
    private ?string $observaciones;
    /** @var string[] */
    private array $etiquetas;

    /**
     * @param string[] $etiquetas
     */
    public function __construct(
        int $id,
        string $titulo,
        string $descripcion,
        ?string $pasosReproduccion,
        ?string $resultadoEsperado,
        ?string $resultadoObtenido,
        SeveridadIncidencia $severidad,
        PrioridadIncidencia $prioridad,
        EstadoIncidencia $estado,
        ?DateTime $fechaResolucion,
        ?string $solucionAplicada,
        ?string $observaciones,
        array $etiquetas = []
    ) {
        $this->id = $id;
        $this->titulo = $titulo;
        $this->descripcion = $descripcion;
        $this->pasosReproduccion = $pasosReproduccion;
        $this->resultadoEsperado = $resultadoEsperado;
        $this->resultadoObtenido = $resultadoObtenido;
        $this->severidad = $severidad;
        $this->prioridad = $prioridad;
        $this->estado = $estado;
        $this->fechaResolucion = $fechaResolucion;
        $this->solucionAplicada = $solucionAplicada;
        $this->observaciones = $observaciones;
        $this->etiquetas = $etiquetas;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getTitulo(): string
    {
        return $this->titulo;
    }

    public function getDescripcion(): string
    {
        return $this->descripcion;
    }

    public function getPasosReproduccion(): ?string
    {
        return $this->pasosReproduccion;
    }

    public function getResultadoEsperado(): ?string
    {
        return $this->resultadoEsperado;
    }

    public function getResultadoObtenido(): ?string
    {
        return $this->resultadoObtenido;
    }

    public function getSeveridad(): SeveridadIncidencia
    {
        return $this->severidad;
    }

    public function getPrioridad(): PrioridadIncidencia
    {
        return $this->prioridad;
    }

    public function getEstado(): EstadoIncidencia
    {
        return $this->estado;
    }

    public function getFechaResolucion(): ?DateTime
    {
        return $this->fechaResolucion;
    }

    public function getSolucionAplicada(): ?string
    {
        return $this->solucionAplicada;
    }

    public function getObservaciones(): ?string
    {
        return $this->observaciones;
    }

    /**
     * @return string[]
     */
    public function getEtiquetas(): array
    {
        return $this->etiquetas;
    }
}
