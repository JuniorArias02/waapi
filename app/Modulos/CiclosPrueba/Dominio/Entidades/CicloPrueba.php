<?php

namespace App\Modulos\CiclosPrueba\Dominio\Entidades;

use App\Modulos\CiclosPrueba\Dominio\Enumeraciones\EstadoCicloPrueba;
use App\Modulos\CiclosPrueba\Dominio\Enumeraciones\TipoCicloPrueba;
use DateTime;

class CicloPrueba
{
    private ?int $id;
    private int $proyectoId;
    private ?int $versionId;
    private string $nombre;
    private ?string $descripcion;
    private ?TipoCicloPrueba $tipo;
    private EstadoCicloPrueba $estado;
    private ?DateTime $fechaInicio;
    private ?DateTime $fechaFin;
    private ?string $objetivo;
    private ?string $alcance;
    private ?string $conclusion;
    private ?string $observaciones;
    /** @var ActividadCiclo[] */
    private array $actividades;
    private ?DateTime $createdAt;
    private ?DateTime $updatedAt;

    /**
     * @param ActividadCiclo[] $actividades
     */
    public function __construct(
        ?int $id,
        int $proyectoId,
        ?int $versionId,
        string $nombre,
        ?string $descripcion,
        ?TipoCicloPrueba $tipo,
        EstadoCicloPrueba $estado,
        ?DateTime $fechaInicio,
        ?DateTime $fechaFin,
        ?string $objetivo,
        ?string $alcance,
        ?string $conclusion,
        ?string $observaciones,
        array $actividades = [],
        ?DateTime $createdAt = null,
        ?DateTime $updatedAt = null
    ) {
        $this->id = $id;
        $this->proyectoId = $proyectoId;
        $this->versionId = $versionId;
        $this->nombre = $nombre;
        $this->descripcion = $descripcion;
        $this->tipo = $tipo;
        $this->estado = $estado;
        $this->fechaInicio = $fechaInicio;
        $this->fechaFin = $fechaFin;
        $this->objetivo = $objetivo;
        $this->alcance = $alcance;
        $this->conclusion = $conclusion;
        $this->observaciones = $observaciones;
        $this->actividades = $actividades;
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

    public function getVersionId(): ?int
    {
        return $this->versionId;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getDescripcion(): ?string
    {
        return $this->descripcion;
    }

    public function getTipo(): ?TipoCicloPrueba
    {
        return $this->tipo;
    }

    public function getEstado(): EstadoCicloPrueba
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

    public function getObjetivo(): ?string
    {
        return $this->objetivo;
    }

    public function getAlcance(): ?string
    {
        return $this->alcance;
    }

    public function getConclusion(): ?string
    {
        return $this->conclusion;
    }

    public function getObservaciones(): ?string
    {
        return $this->observaciones;
    }

    /**
     * @return ActividadCiclo[]
     */
    public function getActividades(): array
    {
        return $this->actividades;
    }

    public function getCreatedAt(): ?DateTime
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): ?DateTime
    {
        return $this->updatedAt;
    }

    /**
     * @param ActividadCiclo[] $actividades
     */
    public function actualizarDatos(
        ?int $versionId,
        string $nombre,
        ?string $descripcion,
        ?TipoCicloPrueba $tipo,
        EstadoCicloPrueba $estado,
        ?DateTime $fechaInicio,
        ?DateTime $fechaFin,
        ?string $objetivo,
        ?string $alcance,
        ?string $conclusion,
        ?string $observaciones,
        array $actividades
    ): void {
        $this->versionId = $versionId;
        $this->nombre = $nombre;
        $this->descripcion = $descripcion;
        $this->tipo = $tipo;
        $this->estado = $estado;
        $this->fechaInicio = $fechaInicio;
        $this->fechaFin = $fechaFin;
        $this->objetivo = $objetivo;
        $this->alcance = $alcance;
        $this->conclusion = $conclusion;
        $this->observaciones = $observaciones;
        $this->actividades = $actividades;
    }
}
