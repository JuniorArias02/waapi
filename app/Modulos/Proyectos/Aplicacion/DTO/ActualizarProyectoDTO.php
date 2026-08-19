<?php

namespace App\Modulos\Proyectos\Aplicacion\DTO;

use App\Modulos\Proyectos\Dominio\Enumeraciones\EstadoProyecto;
use DateTime;

class ActualizarProyectoDTO
{
    private int $id;
    private int $empresaId;
    private string $nombre;
    private string $codigo;
    private ?string $descripcion;
    private ?string $tipo;
    private EstadoProyecto $estado;
    private ?DateTime $fechaInicio;
    private ?DateTime $fechaFin;
    private ?string $observaciones;

    public function __construct(
        int $id,
        int $empresaId,
        string $nombre,
        string $codigo,
        ?string $descripcion = null,
        ?string $tipo = null,
        EstadoProyecto $estado = EstadoProyecto::ACTIVO,
        ?DateTime $fechaInicio = null,
        ?DateTime $fechaFin = null,
        ?string $observaciones = null
    ) {
        $this->id = $id;
        $this->empresaId = $empresaId;
        $this->nombre = $nombre;
        $this->codigo = $codigo;
        $this->descripcion = $descripcion;
        $this->tipo = $tipo;
        $this->estado = $estado;
        $this->fechaInicio = $fechaInicio;
        $this->fechaFin = $fechaFin;
        $this->observaciones = $observaciones;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getEmpresaId(): int
    {
        return $this->empresaId;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getCodigo(): string
    {
        return $this->codigo;
    }

    public function getDescripcion(): ?string
    {
        return $this->descripcion;
    }

    public function getTipo(): ?string
    {
        return $this->tipo;
    }

    public function getEstado(): EstadoProyecto
    {
        return $this->estado;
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
