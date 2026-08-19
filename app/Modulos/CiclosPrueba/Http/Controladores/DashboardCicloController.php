<?php

namespace App\Modulos\CiclosPrueba\Http\Controladores;

use App\Modulos\Core\Http\Controladores\Controller;
use App\Modulos\CiclosPrueba\Infraestructura\Modelos\CicloPruebaModelo;
use App\Modulos\Ejecuciones\Infraestructura\Modelos\EjecucionCasoPruebaModelo;
use App\Modulos\CasosPrueba\Infraestructura\Modelos\CasoPruebaModelo;
use App\Modulos\Incidencias\Infraestructura\Modelos\IncidenciaModelo;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class DashboardCicloController extends Controller
{
    /**
     * Resumen del ciclo y barra de progreso.
     */
    public function resumen(int $cicloId): JsonResponse
    {
        $ciclo = CicloPruebaModelo::findOrFail($cicloId);

        $pass = EjecucionCasoPruebaModelo::where('ciclo_prueba_id', $cicloId)->where('resultado', 'paso')->count();
        $fail = EjecucionCasoPruebaModelo::where('ciclo_prueba_id', $cicloId)->where('resultado', 'fallo')->count();
        $blocked = EjecucionCasoPruebaModelo::where('ciclo_prueba_id', $cicloId)->where('resultado', 'bloqueado')->count();
        $totalEjecutadas = $pass + $fail + $blocked;

        // Si existen actividades, basamos el % en ellas, sino en total de casos
        $totalPruebas = DB::table('actividades_ciclo')->where('ciclo_prueba_id', $cicloId)->count();
        if ($totalPruebas === 0) {
            $totalPruebas = CasoPruebaModelo::where('proyecto_id', $ciclo->proyecto_id)->count();
        }

        $porcentaje = 0;
        if ($totalPruebas > 0) {
            $porcentaje = round(($totalEjecutadas / $totalPruebas) * 100);
            if ($porcentaje > 100) $porcentaje = 100;
        }

        return response()->json([
            'mensaje' => 'Resumen del ciclo obtenido.',
            'datos' => [
                'id' => $ciclo->id,
                'nombre' => $ciclo->nombre,
                'estado' => strtolower($ciclo->estado->value ?? $ciclo->estado),
                'fecha_inicio' => $ciclo->fecha_inicio,
                'fecha_fin' => $ciclo->fecha_fin,
                'objetivo' => $ciclo->objetivo,
                'alcance' => $ciclo->alcance,
                'conclusion' => $ciclo->conclusion,
                'progreso' => [
                    'pass' => $pass,
                    'fail' => $fail,
                    'blocked' => $blocked,
                    'total_ejecutadas' => $totalEjecutadas,
                    'total_pruebas' => $totalPruebas,
                    'porcentaje_ejecucion' => $porcentaje
                ]
            ]
        ]);
    }

    /**
     * Historial de ejecuciones reales del ciclo.
     */
    public function ejecuciones(int $cicloId): JsonResponse
    {
        $ejecuciones = EjecucionCasoPruebaModelo::with('casoPrueba')
            ->where('ciclo_prueba_id', $cicloId)
            ->orderBy('created_at', 'desc')
            ->get();

        $datos = $ejecuciones->map(function ($ej) {
            return [
                'id' => $ej->id,
                'ciclo_prueba_id' => $ej->ciclo_prueba_id,
                'caso_prueba_id' => $ej->caso_prueba_id,
                'caso_prueba_codigo' => $ej->casoPrueba ? $ej->casoPrueba->codigo : null,
                'caso_prueba_titulo' => $ej->casoPrueba ? $ej->casoPrueba->titulo : null,
                'sede_id' => $ej->sede_id,
                'resultado' => $ej->resultado,
                'observaciones' => $ej->observaciones,
                'fecha_ejecucion' => $ej->fecha_ejecucion,
                'duracion_segundos' => $ej->duracion_segundos,
            ];
        });

        return response()->json([
            'mensaje' => 'Ejecuciones obtenidas correctamente.',
            'datos' => $datos
        ]);
    }

    /**
     * Casos disponibles en el proyecto para ejecutarlos en este ciclo.
     */
    public function casosDisponibles(int $cicloId): JsonResponse
    {
        $ciclo = CicloPruebaModelo::findOrFail($cicloId);
        
        $casos = CasoPruebaModelo::where('proyecto_id', $ciclo->proyecto_id)->get();

        $datos = $casos->map(function ($caso) {
            return [
                'id' => $caso->id,
                'codigo' => $caso->codigo,
                'titulo' => $caso->titulo,
                'prioridad' => $caso->prioridad,
                'tipo' => $caso->tipo,
                'estado' => $caso->estado,
            ];
        });

        return response()->json([
            'mensaje' => 'Casos de prueba disponibles obtenidos.',
            'datos' => $datos
        ]);
    }

    /**
     * Actividades (Bitácora) del ciclo.
     */
    public function actividades(int $cicloId): JsonResponse
    {
        $actividades = DB::table('actividades_ciclo')
            ->where('ciclo_prueba_id', $cicloId)
            ->orderBy('orden', 'asc')
            ->get();

        return response()->json([
            'mensaje' => 'Actividades obtenidas correctamente.',
            'datos' => $actividades
        ]);
    }

    /**
     * Incidencias que nacieron de una ejecución de este ciclo.
     */
    public function incidencias(int $cicloId): JsonResponse
    {
        // Traer ejecuciones del ciclo
        $ejecucionesIds = EjecucionCasoPruebaModelo::where('ciclo_prueba_id', $cicloId)
            ->pluck('id')
            ->toArray();

        // Si no hay ejecuciones, no habrá incidencias vinculadas
        if (empty($ejecucionesIds)) {
            return response()->json([
                'mensaje' => 'Incidencias obtenidas correctamente.',
                'datos' => []
            ]);
        }

        $incidencias = IncidenciaModelo::whereIn('ejecucion_id', $ejecucionesIds)
            ->orderBy('created_at', 'desc')
            ->get();

        $datos = $incidencias->map(function ($inc) {
            return [
                'id' => $inc->id,
                'ejecucion_id' => $inc->ejecucion_id,
                'codigo' => $inc->codigo,
                'titulo' => $inc->titulo,
                'severidad' => $inc->severidad,
                'prioridad' => $inc->prioridad,
                'estado' => $inc->estado,
                'fecha_reporte' => $inc->fecha_reporte,
            ];
        });

        return response()->json([
            'mensaje' => 'Incidencias obtenidas correctamente.',
            'datos' => $datos
        ]);
    }
}
