<?php

namespace App\Modulos\Incidencias\Dominio\Entidades;

class Etiqueta
{
    private ?int $id;
    private int $proyectoId;
    private string $nombre;

    public function __construct(
        ?int $id,
        int $proyectoId,
        string $nombre
    ) {
        $this->id = $id;
        $this->proyectoId = $proyectoId;
        $this->nombre = $nombre;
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
}
