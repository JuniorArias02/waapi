<?php

namespace App\Modulos\Versiones\Http\Controladores;

use App\Modulos\Core\Http\Controladores\Controller;
use App\Modulos\CasosPrueba\Aplicacion\CasosDeUso\ListarCasosPrueba;
use App\Modulos\CasosPrueba\Http\Resources\CasoPruebaResource;
use App\Modulos\CiclosPrueba\Aplicacion\CasosDeUso\ListarCiclosPrueba;
use App\Modulos\CiclosPrueba\Http\Resources\CicloPruebaResource;
use App\Modulos\Incidencias\Aplicacion\CasosDeUso\ListarIncidencias;
use App\Modulos\Incidencias\Http\Resources\IncidenciaResource;
use App\Modulos\Requerimientos\Aplicacion\CasosDeUso\ListarRequerimientos;
use App\Modulos\Requerimientos\Http\Resources\RequerimientoResource;
use App\Modulos\Versiones\Aplicacion\CasosDeUso\ObtenerVersion;
use App\Modulos\Dashboard\Dominio\Interfaces\RepositorioEstadisticas;
use App\Modulos\CiclosPrueba\Infraestructura\Modelos\CicloPruebaModelo;
use App\Modulos\Ejecuciones\Infraestructura\Modelos\EjecucionCasoPruebaModelo;
use App\Modulos\Incidencias\Infraestructura\Modelos\IncidenciaModelo;
use Illuminate\Http\JsonResponse;

class DashboardVersionController extends Controller
{
    public function resumen(int $versionId, ObtenerVersion $obtenerVersion, RepositorioEstadisticas $estadisticas): JsonResponse
    {
        $version = $obtenerVersion->ejecutar($versionId);
        $resumen = $estadisticas->obtenerResumenVersion($versionId, $version->getProyectoId());

        return response()->json([
            'mensaje' => 'Resumen de versión obtenido.',
            'datos' => $resumen
        ], 200);
    }

    public function requerimientos(int $versionId, ObtenerVersion $obtenerVersion, ListarRequerimientos $listarRequerimientos): JsonResponse
    {
        $version = $obtenerVersion->ejecutar($versionId);
        $requerimientos = $listarRequerimientos->ejecutar($version->getProyectoId(), $versionId);

        return response()->json([
            'mensaje' => 'Requerimientos obtenidos correctamente.',
            'datos' => RequerimientoResource::collection($requerimientos)
        ], 200);
    }

    public function ciclosPrueba(int $versionId, ListarCiclosPrueba $listarCiclosPrueba): JsonResponse
    {
        $ciclos = $listarCiclosPrueba->ejecutar(null, $versionId);

        return response()->json([
            'mensaje' => 'Ciclos de prueba obtenidos correctamente.',
            'datos' => CicloPruebaResource::collection($ciclos)
        ], 200);
    }

    public function casosPrueba(int $versionId, ObtenerVersion $obtenerVersion, ListarCasosPrueba $listarCasosPrueba): JsonResponse
    {
        $version = $obtenerVersion->ejecutar($versionId);
        $casos = $listarCasosPrueba->ejecutar($version->getProyectoId(), null, $versionId);

        return response()->json([
            'mensaje' => 'Casos de prueba obtenidos correctamente.',
            'datos' => CasoPruebaResource::collection($casos)
        ], 200);
    }

    public function incidencias(int $versionId): JsonResponse
    {
        $ciclosIds = CicloPruebaModelo::where('version_id', $versionId)->pluck('id');
        $ejecucionesIds = EjecucionCasoPruebaModelo::whereIn('ciclo_prueba_id', $ciclosIds)->pluck('id');
        
        $incidencias = IncidenciaModelo::whereIn('ejecucion_id', $ejecucionesIds)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'mensaje' => 'Incidencias obtenidas correctamente.',
            'datos' => IncidenciaResource::collection($incidencias)
        ], 200);
    }
}
