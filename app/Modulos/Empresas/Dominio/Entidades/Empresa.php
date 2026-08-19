<?php

namespace App\Modulos\Empresas\Dominio\Entidades;

use DateTime;

class Empresa
{
    private ?int $id;
    private string $nombre;
    private ?string $identificacion;
    private ?string $contacto;
    private ?string $email;
    private ?string $telefono;
    private ?string $observaciones;
    private bool $activo;
    private ?DateTime $createdAt;
    private ?DateTime $updatedAt;

    public function __construct(
        ?int $id,
        string $nombre,
        ?string $identificacion = null,
        ?string $contacto = null,
        ?string $email = null,
        ?string $telefono = null,
        ?string $observaciones = null,
        bool $activo = true,
        ?DateTime $createdAt = null,
        ?DateTime $updatedAt = null
    ) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->identificacion = $identificacion;
        $this->contacto = $contacto;
        $this->email = $email;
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

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getIdentificacion(): ?string
    {
        return $this->identificacion;
    }

    public function getContacto(): ?string
    {
        return $this->contacto;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function getTelefono(): ?string
    {
        return $this->telefono;
    }

    public function getObservaciones(): ?string
    {
        return $this->observaciones;
    }

    public function estaActiva(): bool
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
        ?string $identificacion,
        ?string $contacto,
        ?string $email,
        ?string $telefono,
        ?string $observaciones,
        bool $activo
    ): void {
        $this->nombre = $nombre;
        $this->identificacion = $identificacion;
        $this->contacto = $contacto;
        $this->email = $email;
        $this->telefono = $telefono;
        $this->observaciones = $observaciones;
        $this->activo = $activo;
    }
}
