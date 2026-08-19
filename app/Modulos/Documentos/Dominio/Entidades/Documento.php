<?php

namespace App\Modulos\Documentos\Dominio\Entidades;

use App\Modulos\Documentos\Dominio\Enumeraciones\TipoDocumento;
use DateTime;

class Documento
{
    private ?int $id;
    private int $proyectoId;
    private ?int $cicloPruebaId;
    private ?int $requerimientoId;
    private TipoDocumento $tipo;
    private string $nombre;
    private ?string $descripcion;
    private string $ruta;
    private string $formato;
    private DateTime $fechaGeneracion;
    private ?DateTime $createdAt;

    public function __construct(
        ?int $id,
        int $proyectoId,
        ?int $cicloPruebaId,
        ?int $requerimientoId,
        TipoDocumento $tipo,
        string $nombre,
        ?string $descripcion,
        string $ruta,
        string $formato,
        DateTime $fechaGeneracion,
        ?DateTime $createdAt = null
    ) {
        $this->id = $id;
        $this->proyectoId = $proyectoId;
        $this->cicloPruebaId = $cicloPruebaId;
        $this->requerimientoId = $requerimientoId;
        $this->tipo = $tipo;
        $this->nombre = $nombre;
        $this->descripcion = $descripcion;
        $this->ruta = $ruta;
        $this->formato = $formato;
        $this->fechaGeneracion = $fechaGeneracion;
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

    public function getCicloPruebaId(): ?int
    {
        return $this->cicloPruebaId;
    }

    public function getRequerimientoId(): ?int
    {
        return $this->requerimientoId;
    }

    public function getTipo(): TipoDocumento
    {
        return $this->tipo;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getDescripcion(): ?string
    {
        return $this->descripcion;
    }

    public function getRuta(): string
    {
        return $this->ruta;
    }

    public function getFormato(): string
    {
        return $this->formato;
    }

    public function getFechaGeneracion(): DateTime
    {
        return $this->fechaGeneracion;
    }

    public function getCreatedAt(): ?DateTime
    {
        return $this->createdAt;
    }
}
