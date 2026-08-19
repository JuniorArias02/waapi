<?php

namespace App\Modulos\Dashboard\Aplicacion\DTO;

class ResumenDashboardDTO
{
    private int $proyectosActivos;
    private int $requerimientosPendientes;
    private int $casosPrueba;
    private int $pruebasEjecutadas;
    private int $incidenciasAbiertas;
    private int $incidenciasCriticas;

    public function __construct(
        int $proyectosActivos,
        int $requerimientosPendientes,
        int $casosPrueba,
        int $pruebasEjecutadas,
        int $incidenciasAbiertas,
        int $incidenciasCriticas
    ) {
        $this->proyectosActivos = $proyectosActivos;
        $this->requerimientosPendientes = $requerimientosPendientes;
        $this->casosPrueba = $casosPrueba;
        $this->pruebasEjecutadas = $pruebasEjecutadas;
        $this->incidenciasAbiertas = $incidenciasAbiertas;
        $this->incidenciasCriticas = $incidenciasCriticas;
    }

    public function getProyectosActivos(): int
    {
        return $this->proyectosActivos;
    }

    public function getRequerimientosPendientes(): int
    {
        return $this->requerimientosPendientes;
    }

    public function getCasosPrueba(): int
    {
        return $this->casosPrueba;
    }

    public function getPruebasEjecutadas(): int
    {
        return $this->pruebasEjecutadas;
    }

    public function getIncidenciasAbiertas(): int
    {
        return $this->incidenciasAbiertas;
    }

    public function getIncidenciasCriticas(): int
    {
        return $this->incidenciasCriticas;
    }

    public function toArray(): array
    {
        return [
            'proyectos_activos' => $this->proyectosActivos,
            'requerimientos_pendientes' => $this->requerimientosPendientes,
            'casos_prueba' => $this->casosPrueba,
            'pruebas_ejecutadas' => $this->pruebasEjecutadas,
            'incidencias_abiertas' => $this->incidenciasAbiertas,
            'incidencias_criticas' => $this->incidenciasCriticas,
        ];
    }
}
