<?php

namespace App\Modulos\Dashboard\Aplicacion\DTO;

class EstadoPruebasDTO
{
    private string $numeroCiclo;
    private string $version;
    private int $pass;
    private int $fail;
    private int $blocked;
    private int $pendientes;
    private int $totalEjecutadas;
    private int $totalPruebas;
    private int $porcentajeAvance;

    public function __construct(
        string $numeroCiclo,
        string $version,
        int $pass,
        int $fail,
        int $blocked,
        int $pendientes,
        int $totalEjecutadas,
        int $totalPruebas
    ) {
        $this->numeroCiclo = $numeroCiclo;
        $this->version = $version;
        $this->pass = $pass;
        $this->fail = $fail;
        $this->blocked = $blocked;
        $this->pendientes = $pendientes;
        $this->totalEjecutadas = $totalEjecutadas;
        $this->totalPruebas = $totalPruebas;
        
        $this->porcentajeAvance = $totalPruebas > 0 ? (int) round(($totalEjecutadas / $totalPruebas) * 100) : 0;
    }

    public function toArray(): array
    {
        return [
            'ciclo' => [
                'numero' => $this->numeroCiclo,
                'version' => $this->version
            ],
            'resultados' => [
                'pass' => $this->pass,
                'fail' => $this->fail,
                'blocked' => $this->blocked,
                'pendientes' => $this->pendientes
            ],
            'ejecutadas' => $this->totalEjecutadas,
            'porcentaje_avance' => $this->porcentajeAvance,
        ];
    }
}
