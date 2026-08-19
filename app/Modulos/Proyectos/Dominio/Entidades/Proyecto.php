<?php

namespace App\Modulos\Proyectos\Dominio\Entidades;

use App\Modulos\Proyectos\Dominio\Enumeraciones\EstadoProyecto;
use App\Modulos\Empresas\Dominio\Entidades\Empresa;
use DateTime;

class Proyecto
{
    private ?int $id;
    private int $empresaId;
    private string $nombre;
    private string $codigo;
    private ?string $descripcion;
    private ?string $tipo;
    private EstadoProyecto $estado;
    private ?DateTime $fechaInicio;
    private ?DateTime $fechaFin;
    private ?string $observaciones;
    private ?DateTime $createdAt;
    private ?DateTime $updatedAt;
    private ?Empresa $empresa = null;

    public function __construct(
        ?int $id,
        int $empresaId,
        string $nombre,
        string $codigo,
        ?string $descripcion = null,
        ?string $tipo = null,
        EstadoProyecto $estado = EstadoProyecto::ACTIVO,
        ?DateTime $fechaInicio = null,
        ?DateTime $fechaFin = null,
        ?string $observaciones = null,
        ?DateTime $createdAt = null,
        ?DateTime $updatedAt = null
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
        $this->createdAt = $createdAt;
        $this->updatedAt = $updatedAt;
    }

    public function getId(): ?int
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

    public function getCreatedAt(): ?DateTime
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): ?DateTime
    {
        return $this->updatedAt;
    }

    public function getEmpresa(): ?Empresa
    {
        return $this->empresa;
    }

    public function setEmpresa(?Empresa $empresa): void
    {
        $this->empresa = $empresa;
    }

    public function actualizarDatos(
        string $nombre,
        string $codigo,
        ?string $descripcion,
        ?string $tipo,
        EstadoProyecto $estado,
        ?DateTime $fechaInicio,
        ?DateTime $fechaFin,
        ?string $observaciones
    ): void {
        $this->nombre = $nombre;
        $this->codigo = $codigo;
        $this->descripcion = $descripcion;
        $this->tipo = $tipo;
        $this->estado = $estado;
        $this->fechaInicio = $fechaInicio;
        $this->fechaFin = $fechaFin;
        $this->observaciones = $observaciones;
    }
}
