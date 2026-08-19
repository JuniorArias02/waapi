<?php

namespace App\Modulos\Dashboard\Aplicacion\DTO;

class CicloActivoDTO
{
    private string $numero; // Ej: '03'
    private string $nombre;
    private string $version;
    private string $descripcion;
    private int $totalPruebas;
    private int $ejecutadas;
    private int $porcentajeAvance;

    public function __construct(
        string $numero,
        string $nombre,
        string $version,
        string $descripcion,
        int $totalPruebas,
        int $ejecutadas
    ) {
        $this->numero = $numero;
        $this->nombre = $nombre;
        $this->version = $version;
        $this->descripcion = $descripcion;
        $this->totalPruebas = $totalPruebas;
        $this->ejecutadas = $ejecutadas;
        
        $this->porcentajeAvance = $totalPruebas > 0 ? (int) round(($ejecutadas / $totalPruebas) * 100) : 0;
    }

    public function toArray(): array
    {
        return [
            'numero' => $this->numero,
            'nombre' => $this->nombre,
            'version' => $this->version,
            'descripcion' => $this->descripcion,
            'total_pruebas' => $this->totalPruebas,
            'ejecutadas' => $this->ejecutadas,
            'porcentaje_avance' => $this->porcentajeAvance,
        ];
    }
}
