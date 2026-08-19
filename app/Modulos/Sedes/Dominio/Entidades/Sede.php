<?php

namespace App\Modulos\Sedes\Dominio\Entidades;

use DateTime;

class Sede
{
    private ?int $id;
    private int $proyectoId;
    private string $nombre;
    private string $codigo;
    private ?string $direccion;
    private ?string $ciudad;
    private ?string $departamento;
    private ?string $contacto;
    private ?string $telefono;
    private ?string $observaciones;
    private bool $activo;
    private ?DateTime $createdAt;
    private ?DateTime $updatedAt;

    public function __construct(
        ?int $id,
        int $proyectoId,
        string $nombre,
        string $codigo,
        ?string $direccion = null,
        ?string $ciudad = null,
        ?string $departamento = null,
        ?string $contacto = null,
        ?string $telefono = null,
        ?string $observaciones = null,
        bool $activo = true,
        ?DateTime $createdAt = null,
        ?DateTime $updatedAt = null
    ) {
        $this->id = $id;
        $this->proyectoId = $proyectoId;
        $this->nombre = $nombre;
        $this->codigo = $codigo;
        $this->direccion = $direccion;
        $this->ciudad = $ciudad;
        $this->departamento = $departamento;
        $this->contacto = $contacto;
        $this->telefono = $telefono;
        $this->observaciones = $observaciones;
        $this->activo = $activo;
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

    public function getCodigo(): string
    {
        return $this->codigo;
    }

    public function getDireccion(): ?string
    {
        return $this->direccion;
    }

    public function getCiudad(): ?string
    {
        return $this->ciudad;
    }

    public function getDepartamento(): ?string
    {
        return $this->departamento;
    }

    public function getContacto(): ?string
    {
        return $this->contacto;
    }

    public function getTelefono(): ?string
    {
        return $this->telefono;
    }

    public function getObservaciones(): ?string
    {
        return $this->observaciones;
    }

    public function isActivo(): bool
    {
        return $this->activo;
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
        string $codigo,
        ?string $direccion,
        ?string $ciudad,
        ?string $departamento,
        ?string $contacto,
        ?string $telefono,
        ?string $observaciones,
        bool $activo
    ): void {
        $this->nombre = $nombre;
        $this->codigo = $codigo;
        $this->direccion = $direccion;
        $this->ciudad = $ciudad;
        $this->departamento = $departamento;
        $this->contacto = $contacto;
        $this->telefono = $telefono;
        $this->observaciones = $observaciones;
        $this->activo = $activo;
    }
}
