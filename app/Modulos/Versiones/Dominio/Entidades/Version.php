<?php

namespace App\Modulos\Versiones\Dominio\Entidades;

use App\Modulos\Versiones\Dominio\Enumeraciones\EstadoVersion;
use DateTime;

class Version
{
    private ?int $id;
    private int $proyectoId;
    private string $nombre;
    private string $version;
    private ?string $descripcion;
    private ?DateTime $fechaLanzamiento;
    private EstadoVersion $estado;
    private ?string $observaciones;
    private ?DateTime $createdAt;
    private ?DateTime $updatedAt;

    public function __construct(
        ?int $id,
        int $proyectoId,
        string $nombre,
        string $version,
        ?string $descripcion,
        ?DateTime $fechaLanzamiento,
        EstadoVersion $estado,
        ?string $observaciones = null,
        ?DateTime $createdAt = null,
        ?DateTime $updatedAt = null
    ) {
        $this->id = $id;
        $this->proyectoId = $proyectoId;
        $this->nombre = $nombre;
        $this->version = $version;
        $this->descripcion = $descripcion;
        $this->fechaLanzamiento = $fechaLanzamiento;
        $this->estado = $estado;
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

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getVersion(): string
    {
        return $this->version;
    }

    public function getDescripcion(): ?string
    {
        return $this->descripcion;
    }

    public function getFechaLanzamiento(): ?DateTime
    {
        return $this->fechaLanzamiento;
    }

    public function getEstado(): EstadoVersion
    {
        return $this->estado;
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
        string $nombre,
        string $version,
        ?string $descripcion,
        ?DateTime $fechaLanzamiento,
        EstadoVersion $estado,
        ?string $observaciones
    ): void {
        $this->nombre = $nombre;
        $this->version = $version;
        $this->descripcion = $descripcion;
        $this->fechaLanzamiento = $fechaLanzamiento;
        $this->estado = $estado;
        $this->observaciones = $observaciones;
    }
}
