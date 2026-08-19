<?php

namespace App\Modulos\Evidencias\Aplicacion\DTO;

class SubirEvidenciaDTO
{
    private int $proyectoId;
    private ?int $incidenciaId;
    private ?int $ejecucionId;
    private ?int $actividadCicloId;
    private ?string $descripcion;
    /** @var mixed $archivo Laravel UploadedFile */
    private $archivo;

    public function __construct(
        int $proyectoId,
        ?int $incidenciaId,
        ?int $ejecucionId,
        ?int $actividadCicloId,
        ?string $descripcion,
        $archivo
    ) {
        $this->proyectoId = $proyectoId;
        $this->incidenciaId = $incidenciaId;
        $this->ejecucionId = $ejecucionId;
        $this->actividadCicloId = $actividadCicloId;
        $this->descripcion = $descripcion;
        $this->archivo = $archivo;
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

    public function getDescripcion(): ?string
    {
        return $this->descripcion;
    }

    public function getArchivo()
    {
        return $this->archivo;
    }
}
