<?php

namespace App\Modulos\Dashboard\Http\Controladores;

use App\Modulos\Core\Http\Controladores\Controller;
use App\Modulos\Dashboard\Aplicacion\CasosDeUso\ObtenerResumenGeneral;
use App\Modulos\Dashboard\Aplicacion\CasosDeUso\ObtenerActividadReciente;
use App\Modulos\Dashboard\Aplicacion\CasosDeUso\ObtenerRadarQA;
use App\Modulos\Dashboard\Aplicacion\CasosDeUso\ObtenerCicloActivo;
use App\Modulos\Dashboard\Aplicacion\CasosDeUso\ObtenerEstadoPruebas;
use App\Modulos\Dashboard\Aplicacion\CasosDeUso\ObtenerProyectosRecientes;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class DashboardController extends Controller
{
    private ObtenerResumenGeneral $obtenerResumenGeneral;
    private ObtenerActividadReciente $obtenerActividadReciente;
    private ObtenerRadarQA $obtenerRadarQA;
    private ObtenerCicloActivo $obtenerCicloActivo;
    private ObtenerEstadoPruebas $obtenerEstadoPruebas;
    private ObtenerProyectosRecientes $obtenerProyectosRecientes;

    public function __construct(
        ObtenerResumenGeneral $obtenerResumenGeneral,
        ObtenerActividadReciente $obtenerActividadReciente,
        ObtenerRadarQA $obtenerRadarQA,
        ObtenerCicloActivo $obtenerCicloActivo,
        ObtenerEstadoPruebas $obtenerEstadoPruebas,
        ObtenerProyectosRecientes $obtenerProyectosRecientes
    ) {
        $this->obtenerResumenGeneral = $obtenerResumenGeneral;
        $this->obtenerActividadReciente = $obtenerActividadReciente;
        $this->obtenerRadarQA = $obtenerRadarQA;
        $this->obtenerCicloActivo = $obtenerCicloActivo;
        $this->obtenerEstadoPruebas = $obtenerEstadoPruebas;
        $this->obtenerProyectosRecientes = $obtenerProyectosRecientes;
    }

    #[OA\Get(
        path: '/api/dashboard/resumen',
        operationId: 'obtenerResumenDashboard',
        description: 'Obtiene las estadísticas generales para la pantalla principal del dashboard',
        summary: 'Resumen Dashboard',
        security: [['bearerAuth' => []]],
        tags: ['Dashboard']
    )]
    #[OA\Response(response: 200, description: 'Resumen obtenido correctamente')]
    public function resumen(): JsonResponse
    {
        $resumen = $this->obtenerResumenGeneral->ejecutar();

        return response()->json([
            'mensaje' => 'Estadísticas del dashboard obtenidas correctamente.',
            'datos' => $resumen->toArray()
        ], 200);
    }

    #[OA\Get(
        path: '/api/dashboard/actividad-reciente',
        operationId: 'obtenerActividadRecienteDashboard',
        description: 'Obtiene la actividad reciente para el dashboard',
        summary: 'Actividad Reciente',
        security: [['bearerAuth' => []]],
        tags: ['Dashboard']
    )]
    #[OA\Response(response: 200, description: 'Actividad obtenida correctamente')]
    public function actividadReciente(): JsonResponse
    {
        $actividades = $this->obtenerActividadReciente->ejecutar();
        return response()->json([
            'mensaje' => 'Actividad reciente obtenida',
            'datos' => array_map(fn($a) => $a->toArray(), $actividades)
        ], 200);
    }

    #[OA\Get(
        path: '/api/dashboard/radar',
        operationId: 'obtenerRadarDashboard',
        description: 'Obtiene los ítems críticos del radar QA',
        summary: 'Radar QA',
        security: [['bearerAuth' => []]],
        tags: ['Dashboard']
    )]
    #[OA\Response(response: 200, description: 'Radar obtenido correctamente')]
    public function radar(): JsonResponse
    {
        $radar = $this->obtenerRadarQA->ejecutar();
        return response()->json([
            'mensaje' => 'Radar QA obtenido',
            'datos' => array_map(fn($r) => $r->toArray(), $radar)
        ], 200);
    }

    #[OA\Get(
        path: '/api/dashboard/ciclo-activo',
        operationId: 'obtenerCicloActivoDashboard',
        description: 'Obtiene la información del ciclo de pruebas activo',
        summary: 'Ciclo Activo',
        security: [['bearerAuth' => []]],
        tags: ['Dashboard']
    )]
    #[OA\Response(response: 200, description: 'Ciclo activo obtenido correctamente')]
    public function cicloActivo(): JsonResponse
    {
        $ciclo = $this->obtenerCicloActivo->ejecutar();
        return response()->json([
            'mensaje' => $ciclo ? 'Ciclo activo obtenido' : 'No hay ciclo activo',
            'datos' => $ciclo ? $ciclo->toArray() : null
        ], 200);
    }

    #[OA\Get(
        path: '/api/dashboard/estado-pruebas',
        operationId: 'obtenerEstadoPruebasDashboard',
        description: 'Obtiene el desglose del estado del ciclo de pruebas',
        summary: 'Estado de Pruebas',
        security: [['bearerAuth' => []]],
        tags: ['Dashboard']
    )]
    #[OA\Response(response: 200, description: 'Estado de pruebas obtenido correctamente')]
    public function estadoPruebas(): JsonResponse
    {
        $estado = $this->obtenerEstadoPruebas->ejecutar();
        return response()->json([
            'mensaje' => $estado ? 'Estado de pruebas obtenido' : 'No hay ciclo activo',
            'datos' => $estado ? $estado->toArray() : null
        ], 200);
    }

    #[OA\Get(
        path: '/api/dashboard/proyectos-recientes',
        operationId: 'obtenerProyectosRecientesDashboard',
        description: 'Obtiene el widget de proyectos recientes',
        summary: 'Proyectos Recientes',
        security: [['bearerAuth' => []]],
        tags: ['Dashboard']
    )]
    #[OA\Response(response: 200, description: 'Datos del widget obtenidos correctamente')]
    public function proyectosRecientes(): JsonResponse
    {
        $datos = $this->obtenerProyectosRecientes->ejecutar();
        return response()->json([
            'mensaje' => 'Datos obtenidos',
            'datos' => $datos->toArray()
        ], 200);
    }
}
