<?php

namespace App\Modulos\Versiones\Aplicacion\DTO;

use App\Modulos\Versiones\Dominio\Enumeraciones\EstadoVersion;
use DateTime;

class CrearVersionDTO
{
    private int $proyectoId;
    private string $nombre;
    private string $version;
    private ?string $descripcion;
    private ?DateTime $fechaLanzamiento;
    private EstadoVersion $estado;
    private ?string $observaciones;

    public function __construct(
        int $proyectoId,
        string $nombre,
        string $version,
        ?string $descripcion,
        ?DateTime $fechaLanzamiento,
        EstadoVersion $estado,
        ?string $observaciones = null
    ) {
        $this->proyectoId = $proyectoId;
        $this->nombre = $nombre;
        $this->version = $version;
        $this->descripcion = $descripcion;
        $this->fechaLanzamiento = $fechaLanzamiento;
        $this->estado = $estado;
        $this->observaciones = $observaciones;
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
}
