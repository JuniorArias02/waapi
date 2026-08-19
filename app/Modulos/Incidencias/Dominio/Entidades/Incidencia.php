<?php

namespace App\Modulos\Incidencias\Dominio\Entidades;

use App\Modulos\Incidencias\Dominio\Enumeraciones\EstadoIncidencia;
use App\Modulos\Incidencias\Dominio\Enumeraciones\PrioridadIncidencia;
use App\Modulos\Incidencias\Dominio\Enumeraciones\SeveridadIncidencia;
use DateTime;

class Incidencia
{
    private ?int $id;
    private int $proyectoId;
    private ?int $requerimientoId;
    private ?int $casoPruebaId;
    private ?int $ejecucionId;
    private ?int $sedeId;
    private string $codigo;
    private string $titulo;
    private string $descripcion;
    private ?string $pasosReproduccion;
    private ?string $resultadoEsperado;
    private ?string $resultadoObtenido;
    private SeveridadIncidencia $severidad;
    private PrioridadIncidencia $prioridad;
    private EstadoIncidencia $estado;
    private DateTime $fechaReporte;
    private ?DateTime $fechaResolucion;
    private ?string $solucionAplicada;
    private ?string $observaciones;
    /** @var Etiqueta[] */
    private array $etiquetas;
    private ?DateTime $createdAt;
    private ?DateTime $updatedAt;

    /**
     * @param Etiqueta[] $etiquetas
     */
    public function __construct(
        ?int $id,
        int $proyectoId,
        ?int $requerimientoId,
        ?int $casoPruebaId,
        ?int $ejecucionId,
        ?int $sedeId,
        string $codigo,
        string $titulo,
        string $descripcion,
        ?string $pasosReproduccion,
        ?string $resultadoEsperado,
        ?string $resultadoObtenido,
        SeveridadIncidencia $severidad,
        PrioridadIncidencia $prioridad,
        EstadoIncidencia $estado,
        DateTime $fechaReporte,
        ?DateTime $fechaResolucion,
        ?string $solucionAplicada,
        ?string $observaciones,
        array $etiquetas = [],
        ?DateTime $createdAt = null,
        ?DateTime $updatedAt = null
    ) {
        $this->id = $id;
        $this->proyectoId = $proyectoId;
        $this->requerimientoId = $requerimientoId;
        $this->casoPruebaId = $casoPruebaId;
        $this->ejecucionId = $ejecucionId;
        $this->sedeId = $sedeId;
        $this->codigo = $codigo;
        $this->titulo = $titulo;
        $this->descripcion = $descripcion;
        $this->pasosReproduccion = $pasosReproduccion;
        $this->resultadoEsperado = $resultadoEsperado;
        $this->resultadoObtenido = $resultadoObtenido;
        $this->severidad = $severidad;
        $this->prioridad = $prioridad;
        $this->estado = $estado;
        $this->fechaReporte = $fechaReporte;
        $this->fechaResolucion = $fechaResolucion;
        $this->solucionAplicada = $solucionAplicada;
        $this->observaciones = $observaciones;
        $this->etiquetas = $etiquetas;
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

    public function getRequerimientoId(): ?int
    {
        return $this->requerimientoId;
    }

    public function getCasoPruebaId(): ?int
    {
        return $this->casoPruebaId;
    }

    public function getEjecucionId(): ?int
    {
        return $this->ejecucionId;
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

    public function getFechaReporte(): DateTime
    {
        return $this->fechaReporte;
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
     * @return Etiqueta[]
     */
    public function getEtiquetas(): array
    {
        return $this->etiquetas;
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
     * @param string[] $nombresEtiquetas
     */
    public function actualizarDatos(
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
        array $nombresEtiquetas
    ): void {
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

        // Limpiar etiquetas actuales y asignar nuevas como objetos temporales sin ID.
        // El repositorio se encargará de vincularlas/crearlas.
        $this->etiquetas = array_map(function (string $nombre) {
            return new Etiqueta(null, $this->proyectoId, $nombre);
        }, $nombresEtiquetas);
    }
}
