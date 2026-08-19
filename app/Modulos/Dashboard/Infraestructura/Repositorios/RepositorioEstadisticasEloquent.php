<?php

namespace App\Modulos\Dashboard\Infraestructura\Repositorios;

use App\Modulos\CasosPrueba\Infraestructura\Modelos\CasoPruebaModelo;
use App\Modulos\Dashboard\Dominio\Interfaces\RepositorioEstadisticas;
use App\Modulos\Ejecuciones\Infraestructura\Modelos\EjecucionCasoPruebaModelo;
use App\Modulos\Incidencias\Infraestructura\Modelos\IncidenciaModelo;
use App\Modulos\Proyectos\Infraestructura\Modelos\ProyectoModelo;
use App\Modulos\Requerimientos\Infraestructura\Modelos\RequerimientoModelo;
use App\Modulos\CiclosPrueba\Infraestructura\Modelos\CicloPruebaModelo;
use App\Modulos\Versiones\Infraestructura\Modelos\VersionModelo;
use Illuminate\Support\Facades\DB;

class RepositorioEstadisticasEloquent implements RepositorioEstadisticas
{
    public function contarProyectosActivos(): int
    {
        // Se asume que 'activo' o 'ACTIVO' es el estado para proyectos en curso.
        return ProyectoModelo::where('estado', 'ACTIVO')->count();
    }

    public function contarRequerimientosPendientes(): int
    {
        return RequerimientoModelo::where('estado', 'PENDIENTE')->count();
    }

    public function contarCasosPrueba(): int
    {
        return CasoPruebaModelo::count();
    }

    public function contarPruebasEjecutadas(): int
    {
        return EjecucionCasoPruebaModelo::count();
    }

    public function contarIncidenciasAbiertas(): int
    {
        return IncidenciaModelo::where('estado', 'ABIERTO')->count();
    }

    public function contarIncidenciasCriticas(): int
    {
        return IncidenciaModelo::where('estado', 'ABIERTO')
            ->where('severidad', 'CRITICA')
            ->count();
    }

    public function obtenerActividadReciente(int $limite = 5): array
    {
        $actividades = [];

        // Incidencias recientes
        $incidencias = IncidenciaModelo::orderBy('created_at', 'desc')->take($limite)->get();
        foreach ($incidencias as $inc) {
            $actividades[] = [
                'id_contexto' => 'BUG-' . str_pad($inc->id, 3, '0', STR_PAD_LEFT),
                'titulo' => 'Registraste ' . 'BUG-' . str_pad($inc->id, 3, '0', STR_PAD_LEFT),
                'descripcion' => $inc->titulo,
                'fecha' => $inc->created_at->diffForHumans(),
                'tipo' => 'bug',
                'raw_date' => $inc->created_at
            ];
        }

        // Ejecuciones recientes
        $ejecuciones = EjecucionCasoPruebaModelo::orderBy('created_at', 'desc')->take($limite)->get();
        foreach ($ejecuciones as $ej) {
            $actividades[] = [
                'id_contexto' => 'CP-' . str_pad($ej->caso_prueba_id, 3, '0', STR_PAD_LEFT),
                'titulo' => 'Ejecutaste ' . 'CP-' . str_pad($ej->caso_prueba_id, 3, '0', STR_PAD_LEFT),
                'descripcion' => 'Resultado ' . $ej->resultado,
                'fecha' => $ej->created_at->diffForHumans(),
                'tipo' => 'ejecucion',
                'raw_date' => $ej->created_at
            ];
        }

        // Requerimientos recientes
        $requerimientos = RequerimientoModelo::orderBy('created_at', 'desc')->take($limite)->get();
        foreach ($requerimientos as $req) {
            $actividades[] = [
                'id_contexto' => 'REQ-' . str_pad($req->id, 3, '0', STR_PAD_LEFT),
                'titulo' => 'Creaste ' . 'REQ-' . str_pad($req->id, 3, '0', STR_PAD_LEFT),
                'descripcion' => $req->codigo,
                'fecha' => $req->created_at->diffForHumans(),
                'tipo' => 'requerimiento',
                'raw_date' => $req->created_at
            ];
        }

        // Ordenar por fecha y limitar
        usort($actividades, function ($a, $b) {
            return $b['raw_date'] <=> $a['raw_date'];
        });

        return array_slice($actividades, 0, $limite);
    }

    public function obtenerRadarQA(int $limite = 5): array
    {
        $radar = [];

        // Bugs críticos
        $criticos = IncidenciaModelo::where('estado', 'ABIERTO')
            ->where('severidad', 'CRITICA')
            ->orderBy('created_at', 'desc')
            ->take($limite)
            ->get();

        foreach ($criticos as $inc) {
            $radar[] = [
                'id_contexto' => 'BUG-' . str_pad($inc->id, 3, '0', STR_PAD_LEFT),
                'tipo' => 'bug',
                'nivel' => 'CRÍTICO'
            ];
        }

        // Requerimientos alta prioridad
        $reqs = RequerimientoModelo::where('estado', 'PENDIENTE')
            ->orderBy('created_at', 'desc')
            ->take($limite)
            ->get(); // Assuming no priority field, we just take recent pending

        foreach ($reqs as $req) {
            $radar[] = [
                'id_contexto' => 'REQ-' . str_pad($req->id, 3, '0', STR_PAD_LEFT),
                'tipo' => 'requerimiento',
                'nivel' => 'ALTA'
            ];
        }

        // Fallos recientes
        $fails = EjecucionCasoPruebaModelo::where('resultado', 'FAIL')
            ->orderBy('created_at', 'desc')
            ->take($limite)
            ->get();

        foreach ($fails as $fail) {
            $radar[] = [
                'id_contexto' => 'CP-' . str_pad($fail->caso_prueba_id, 3, '0', STR_PAD_LEFT),
                'tipo' => 'ejecucion',
                'nivel' => 'FAIL'
            ];
        }

        return array_slice($radar, 0, $limite);
    }

    public function obtenerCicloActivo(): ?array
    {
        $ciclo = CicloPruebaModelo::where('estado', 'EN_PROGRESO')->latest()->first();
        if (!$ciclo) {
            return null;
        }

        $version = VersionModelo::find($ciclo->version_id);
        
        $totalPruebas = DB::table('actividades_ciclo')->where('ciclo_id', $ciclo->id)->count();
        $ejecutadas = DB::table('actividades_ciclo')
            ->where('ciclo_id', $ciclo->id)
            ->where('estado', 'COMPLETADO') // Asumiendo que hay estado
            ->count();
            
        // Si no tenemos actividades por defecto, contamos todas las ejecuciones
        if ($totalPruebas === 0) {
            $totalPruebas = CasoPruebaModelo::count();
            $ejecutadas = EjecucionCasoPruebaModelo::count();
        }

        return [
            'numero' => str_pad($ciclo->id, 2, '0', STR_PAD_LEFT),
            'nombre' => $ciclo->nombre,
            'version' => $version ? $version->nombre : '1.0.0',
            'descripcion' => $ciclo->descripcion,
            'total_pruebas' => $totalPruebas,
            'ejecutadas' => $ejecutadas
        ];
    }

    public function obtenerEstadoPruebas(): ?array
    {
        $ciclo = CicloPruebaModelo::where('estado', 'EN_PROGRESO')->latest()->first();
        if (!$ciclo) {
            return null;
        }

        $version = VersionModelo::find($ciclo->version_id);
        
        $totalPruebas = DB::table('actividades_ciclo')->where('ciclo_id', $ciclo->id)->count();
        if ($totalPruebas === 0) {
            $totalPruebas = CasoPruebaModelo::count();
        }

        $pass = EjecucionCasoPruebaModelo::where('ciclo_prueba_id', $ciclo->id)->where('resultado', 'PASS')->count();
        $fail = EjecucionCasoPruebaModelo::where('ciclo_prueba_id', $ciclo->id)->where('resultado', 'FAIL')->count();
        $blocked = EjecucionCasoPruebaModelo::where('ciclo_prueba_id', $ciclo->id)->where('resultado', 'BLOCKED')->count();
        $totalEjecutadas = $pass + $fail + $blocked;
        
        $pendientes = $totalPruebas - $totalEjecutadas;
        if ($pendientes < 0) {
            $pendientes = 0;
        }

        return [
            'numero_ciclo' => str_pad($ciclo->id, 2, '0', STR_PAD_LEFT),
            'version' => $version ? $version->nombre : '1.0.0',
            'pass' => $pass,
            'fail' => $fail,
            'blocked' => $blocked,
            'pendientes' => $pendientes,
            'total_ejecutadas' => $totalEjecutadas,
            'total_pruebas' => $totalPruebas
        ];
    }

    public function obtenerProyectosRecientes(): array
    {
        $incidenciasAbiertas = IncidenciaModelo::where('estado', 'ABIERTO')->count();
        $incidenciasCriticas = IncidenciaModelo::where('estado', 'ABIERTO')->where('severidad', 'CRITICA')->count();
        
        $reqsTotales = RequerimientoModelo::count();
        $reqsPendientes = RequerimientoModelo::where('estado', 'PENDIENTE')->count();

        $casosTotales = CasoPruebaModelo::count();
        $casosEjecutados = EjecucionCasoPruebaModelo::count();

        // Obtener última actividad
        $actividadReciente = $this->obtenerActividadReciente(1);
        
        $ultimaActividadTiempo = 'N/A';
        $ultimaActividadDesc = 'Sin actividad reciente';

        if (count($actividadReciente) > 0) {
            $ultimaActividadTiempo = $actividadReciente[0]['fecha'];
            $ultimaActividadDesc = $actividadReciente[0]['titulo'];
        }

        return [
            'incidencias_abiertas' => $incidenciasAbiertas,
            'incidencias_criticas' => $incidenciasCriticas,
            'requerimientos_totales' => $reqsTotales,
            'requerimientos_pendientes' => $reqsPendientes,
            'casos_prueba_totales' => $casosTotales,
            'casos_prueba_ejecutados' => $casosEjecutados,
            'ultima_actividad_tiempo' => $ultimaActividadTiempo,
            'ultima_actividad_desc' => $ultimaActividadDesc
        ];
    }

    public function obtenerResumenVersion(int $versionId, int $proyectoId): array
    {
        $ultimoCiclo = CicloPruebaModelo::where('version_id', $versionId)
            ->latest()
            ->first();

        $pass = 0;
        $fail = 0;
        $blocked = 0;
        $porcentaje = 0;

        if ($ultimoCiclo) {
            $pass = EjecucionCasoPruebaModelo::where('ciclo_prueba_id', $ultimoCiclo->id)->where('resultado', 'pass')->count();
            $fail = EjecucionCasoPruebaModelo::where('ciclo_prueba_id', $ultimoCiclo->id)->where('resultado', 'fail')->count();
            $blocked = EjecucionCasoPruebaModelo::where('ciclo_prueba_id', $ultimoCiclo->id)->where('resultado', 'blocked')->count();
            $totalEjecutadas = $pass + $fail + $blocked;

            $totalPruebas = EjecucionCasoPruebaModelo::where('ciclo_prueba_id', $ultimoCiclo->id)->count();

            if ($totalPruebas > 0) {
                $porcentaje = round(($totalEjecutadas / $totalPruebas) * 100);
            }
        }

        $ciclosIds = CicloPruebaModelo::where('version_id', $versionId)->pluck('id');
        $ejecucionesIds = EjecucionCasoPruebaModelo::whereIn('ciclo_prueba_id', $ciclosIds)->pluck('id');

        $bug = IncidenciaModelo::whereIn('ejecucion_id', $ejecucionesIds)
            ->whereNotIn('estado', ['resuelta', 'cerrada'])
            ->orderByRaw("FIELD(severidad, 'critica', 'mayor', 'moderada', 'leve') ASC")
            ->orderBy('created_at', 'asc')
            ->first();

        $proximoFoco = 'No hay incidencias abiertas para esta versión.';
        if ($bug) {
            $proximoFoco = 'Resolver ' . $bug->codigo . ' antes de continuar: ' . $bug->titulo;
        }

        return [
            'cobertura' => [
                'pass' => $pass,
                'fail' => $fail,
                'blocked' => $blocked,
                'porcentaje_ejecucion' => $porcentaje
            ],
            'ultimo_ciclo' => [
                'nombre' => $ultimoCiclo ? $ultimoCiclo->nombre : 'Sin ciclos definidos',
                'estado' => $ultimoCiclo ? strtolower($ultimoCiclo->estado) : 'n/a'
            ],
            'proximo_foco' => $proximoFoco
        ];
    }
}
