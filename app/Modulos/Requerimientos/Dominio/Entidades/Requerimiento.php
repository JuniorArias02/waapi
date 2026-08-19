<?php

namespace App\Modulos\Requerimientos\Dominio\Entidades;

use App\Modulos\Requerimientos\Dominio\Enumeraciones\EstadoRequerimiento;
use App\Modulos\Requerimientos\Dominio\Enumeraciones\Prioridad;
use App\Modulos\Requerimientos\Dominio\Enumeraciones\TipoRequerimiento;
use DateTime;

class Requerimiento
{
    private ?int $id;
    private int $proyectoId;
    private ?int $sedeId;
    private string $codigo;
    private string $titulo;
    private ?string $descripcion;
    private TipoRequerimiento $tipo;
    private Prioridad $prioridad;
    private EstadoRequerimiento $estado;
    private ?string $solicitante;
    private ?DateTime $fechaSolicitud;
    private ?DateTime $fechaResolucion;
    private ?string $observaciones;
    private ?DateTime $createdAt;
    private ?DateTime $updatedAt;

    public function __construct(
        ?int $id,
        int $proyectoId,
        ?int $sedeId,
        string $codigo,
        string $titulo,
        ?string $descripcion,
        TipoRequerimiento $tipo,
        Prioridad $prioridad,
        EstadoRequerimiento $estado,
        ?string $solicitante = null,
        ?DateTime $fechaSolicitud = null,
        ?DateTime $fechaResolucion = null,
        ?string $observaciones = null,
        ?DateTime $createdAt = null,
        ?DateTime $updatedAt = null
    ) {
        $this->id = $id;
        $this->proyectoId = $proyectoId;
        $this->sedeId = $sedeId;
        $this->codigo = $codigo;
        $this->titulo = $titulo;
        $this->descripcion = $descripcion;
        $this->tipo = $tipo;
        $this->prioridad = $prioridad;
        $this->estado = $estado;
        $this->solicitante = $solicitante;
        $this->fechaSolicitud = $fechaSolicitud;
        $this->fechaResolucion = $fechaResolucion;
        $this->observaciones = $observaciones;
        $this->createdAt = $createdAt;
        $this->updatedAt = $updatedAt;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getProyectoId(): int
    {
        return $this->proyectoId;
    }

    public function getSedeId(): ?int
    {
        return $this->sedeId;
    }

    public function getCodigo(): string
    {
        return $this->codigo;
    }

    public function getTitulo(): string
    {
        return $this->titulo;
    }

    public function getDescripcion(): ?string
    {
        return $this->descripcion;
    }

    public function getTipo(): TipoRequerimiento
    {
        return $this->tipo;
    }

    public function getPrioridad(): Prioridad
    {
        return $this->prioridad;
    }

    public function getEstado(): EstadoRequerimiento
    {
        return $this->estado;
    }

    public function getSolicitante(): ?string
    {
        return $this->solicitante;
    }

    public function getFechaSolicitud(): ?DateTime
    {
        return $this->fechaSolicitud;
    }

    public function getFechaResolucion(): ?DateTime
    {
        return $this->fechaResolucion;
    }

    public function getObservaciones(): ?string
    {
        return $this->observaciones;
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
        string $codigo,
        string $titulo,
        ?string $descripcion,
        TipoRequerimiento $tipo,
        Prioridad $prioridad,
        EstadoRequerimiento $estado,
        ?string $solicitante,
        ?DateTime $fechaSolicitud,
        ?DateTime $fechaResolucion,
        ?string $observaciones
    ): void {
        $this->sedeId = $sedeId;
        $this->codigo = $codigo;
        $this->titulo = $titulo;
        $this->descripcion = $descripcion;
        $this->tipo = $tipo;
        $this->prioridad = $prioridad;
        $this->estado = $estado;
        $this->solicitante = $solicitante;
        $this->fechaSolicitud = $fechaSolicitud;
        $this->fechaResolucion = $fechaResolucion;
        $this->observaciones = $observaciones;
    }
}
