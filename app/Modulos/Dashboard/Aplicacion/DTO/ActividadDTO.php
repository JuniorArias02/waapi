<?php

namespace App\Modulos\Dashboard\Aplicacion\DTO;

class ActividadDTO
{
    private string $idContexto;
    private string $titulo;
    private string $descripcion;
    private string $fecha;
    private string $tipo; // 'bug', 'ejecucion', 'requerimiento'

    public function __construct(
        string $idContexto,
        string $titulo,
        string $descripcion,
        string $fecha,
        string $tipo
    ) {
        $this->idContexto = $idContexto;
        $this->titulo = $titulo;
        $this->descripcion = $descripcion;
        $this->fecha = $fecha;
        $this->tipo = $tipo;
    }

    public function toArray(): array
    {
        return [
            'id_contexto' => $this->idContexto,
            'titulo' => $this->titulo,
            'descripcion' => $this->descripcion,
            'fecha' => $this->fecha,
            'tipo' => $this->tipo,
        ];
    }
}
