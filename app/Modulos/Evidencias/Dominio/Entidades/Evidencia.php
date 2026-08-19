<?php

namespace App\Modulos\Evidencias\Dominio\Entidades;

use DateTime;

class Evidencia
{
    private ?int $id;
    private int $proyectoId;
    private ?int $incidenciaId;
    private ?int $ejecucionId;
    private ?int $actividadCicloId;
    private string $nombre;
    private ?string $nombreOriginal;
    private string $ruta;
    private ?string $tipo;
    private ?string $extension;
    private ?int $tamanoBytes;
    private ?string $descripcion;
    private ?DateTime $createdAt;

    public function __construct(
        ?int $id,
        int $proyectoId,
        ?int $incidenciaId,
        ?int $ejecucionId,
        ?int $actividadCicloId,
        string $nombre,
        ?string $nombreOriginal,
        string $ruta,
        ?string $tipo,
        ?string $extension,
        ?int $tamanoBytes,
        ?string $descripcion,
        ?DateTime $createdAt = null
    ) {
        $this->id = $id;
        $this->proyectoId = $proyectoId;
        $this->incidenciaId = $incidenciaId;
        $this->ejecucionId = $ejecucionId;
        $this->actividadCicloId = $actividadCicloId;
        $this->nombre = $nombre;
        $this->nombreOriginal = $nombreOriginal;
        $this->ruta = $ruta;
        $this->tipo = $tipo;
        $this->extension = $extension;
        $this->tamanoBytes = $tamanoBytes;
        $this->descripcion = $descripcion;
        $this->createdAt = $createdAt;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getProyectoId(): int
    {
        return $this->proyectoId;
    }

    public function getIncidenciaId(): ?int
    {
        return $this->incidenciaId;
    }

    public function getEjecucionId(): ?int
    {
        return $this->ejecucionId;
    }

    public function getActividadCicloId(): ?int
    {
        return $this->actividadCicloId;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getNombreOriginal(): ?string
    {
        return $this->nombreOriginal;
    }

    public function getRuta(): string
    {
        return $this->ruta;
    }

    public function getTipo(): ?string
    {
        return $this->tipo;
    }

    public function getExtension(): ?string
    {
        return $this->extension;
    }

    public function getTamanoBytes(): ?int
    {
        return $this->tamanoBytes;
    }

    public function getDescripcion(): ?string
    {
        return $this->descripcion;
    }

    public function getCreatedAt(): ?DateTime
    {
        return $this->createdAt;
    }
}
