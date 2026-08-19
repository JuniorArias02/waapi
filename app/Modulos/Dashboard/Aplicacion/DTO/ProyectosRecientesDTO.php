<?php

namespace App\Modulos\Dashboard\Aplicacion\DTO;

class ProyectosRecientesDTO
{
    private int $incidenciasAbiertas;
    private int $incidenciasCriticas;
    private int $requerimientosTotales;
    private int $requerimientosPendientes;
    private int $casosPruebaTotales;
    private int $casosPruebaEjecutados;
    private string $ultimaActividadTiempo;
    private string $ultimaActividadDesc;

    public function __construct(
        int $incidenciasAbiertas,
        int $incidenciasCriticas,
        int $requerimientosTotales,
        int $requerimientosPendientes,
        int $casosPruebaTotales,
        int $casosPruebaEjecutados,
        string $ultimaActividadTiempo,
        string $ultimaActividadDesc
    ) {
        $this->incidenciasAbiertas = $incidenciasAbiertas;
        $this->incidenciasCriticas = $incidenciasCriticas;
        $this->requerimientosTotales = $requerimientosTotales;
        $this->requerimientosPendientes = $requerimientosPendientes;
        $this->casosPruebaTotales = $casosPruebaTotales;
        $this->casosPruebaEjecutados = $casosPruebaEjecutados;
        $this->ultimaActividadTiempo = $ultimaActividadTiempo;
        $this->ultimaActividadDesc = $ultimaActividadDesc;
    }

    public function toArray(): array
    {
        return [
            'incidencias' => [
                'abiertas' => $this->incidenciasAbiertas,
                'criticas' => $this->incidenciasCriticas,
            ],
            'requerimientos' => [
                'totales' => $this->requerimientosTotales,
                'pendientes' => $this->requerimientosPendientes,
            ],
            'casos_prueba' => [
                'totales' => $this->casosPruebaTotales,
                'ejecutados' => $this->casosPruebaEjecutados,
            ],
            'ultima_actividad' => [
                'tiempo' => $this->ultimaActividadTiempo,
                'descripcion' => $this->ultimaActividadDesc,
            ]
        ];
    }
}
