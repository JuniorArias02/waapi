<?php

namespace App\Modulos\Documentos\Aplicacion\DTO;

use App\Modulos\Documentos\Dominio\Enumeraciones\TipoDocumento;

class SubirDocumentoDTO
{
    private int $proyectoId;
    private ?int $cicloPruebaId;
    private ?int $requerimientoId;
    private TipoDocumento $tipo;
    private ?string $descripcion;
    /** @var mixed $archivo Laravel UploadedFile */
    private $archivo;

    public function __construct(
        int $proyectoId,
        ?int $cicloPruebaId,
        ?int $requerimientoId,
        TipoDocumento $tipo,
        ?string $descripcion,
        $archivo
    ) {
        $this->proyectoId = $proyectoId;
        $this->cicloPruebaId = $cicloPruebaId;
        $this->requerimientoId = $requerimientoId;
        $this->tipo = $tipo;
        $this->descripcion = $descripcion;
        $this->archivo = $archivo;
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

    public function getDescripcion(): ?string
    {
        return $this->descripcion;
    }

    public function getArchivo()
    {
        return $this->archivo;
    }
}
