<?php

namespace App\Modulos\Ejecuciones\Http\Controladores;

use App\Modulos\Core\Http\Controladores\Controller;
use App\Modulos\Ejecuciones\Aplicacion\CasosDeUso\ActualizarEjecucion;
use App\Modulos\Ejecuciones\Aplicacion\CasosDeUso\CrearEjecucion;
use App\Modulos\Ejecuciones\Aplicacion\CasosDeUso\EliminarEjecucion;
use App\Modulos\Ejecuciones\Aplicacion\CasosDeUso\ListarEjecuciones;
use App\Modulos\Ejecuciones\Aplicacion\CasosDeUso\ObtenerEjecucion;
use App\Modulos\Ejecuciones\Aplicacion\DTO\ActualizarEjecucionDTO;
use App\Modulos\Ejecuciones\Aplicacion\DTO\CrearEjecucionDTO;
use App\Modulos\Ejecuciones\Dominio\Enumeraciones\ResultadoEjecucion;
use App\Modulos\Ejecuciones\Dominio\Excepciones\EjecucionNoEncontrada;
use App\Modulos\Ejecuciones\Http\Requests\ActualizarEjecucionRequest;
use App\Modulos\Ejecuciones\Http\Requests\CrearEjecucionRequest;
use App\Modulos\Ejecuciones\Http\Resources\EjecucionResource;
use DateTime;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class EjecucionController extends Controller
{
    private ListarEjecuciones $listarEjecuciones;
    private ObtenerEjecucion $obtenerEjecucion;
    private CrearEjecucion $crearEjecucion;
    private ActualizarEjecucion $actualizarEjecucion;
    private EliminarEjecucion $eliminarEjecucion;

    public function __construct(
        ListarEjecuciones $listarEjecuciones,
        ObtenerEjecucion $obtenerEjecucion,
        CrearEjecucion $crearEjecucion,
        ActualizarEjecucion $actualizarEjecucion,
        EliminarEjecucion $eliminarEjecucion
    ) {
        $this->listarEjecuciones = $listarEjecuciones;
        $this->obtenerEjecucion = $obtenerEjecucion;
        $this->crearEjecucion = $crearEjecucion;
        $this->actualizarEjecucion = $actualizarEjecucion;
        $this->eliminarEjecucion = $eliminarEjecucion;
    }

    #[OA\Get(
        path: '/api/ejecuciones',
        operationId: 'listarEjecuciones',
        description: 'Obtiene la lista de ejecuciones de casos de prueba',
        summary: 'Listar Ejecuciones',
        security: [['bearerAuth' => []]],
        tags: ['Ejecuciones']
    )]
    #[OA\Parameter(name: 'ciclo_prueba_id', in: 'query', required: false, schema: new OA\Schema(type: 'integer'))]
    #[OA\Parameter(name: 'caso_prueba_id', in: 'query', required: false, schema: new OA\Schema(type: 'integer'))]
    #[OA\Parameter(name: 'resultado', in: 'query', required: false, schema: new OA\Schema(type: 'string'))]
    #[OA\Response(response: 200, description: 'Lista obtenida correctamente')]
    public function index(Request $request): JsonResponse
    {
        $cicloId = $request->query('ciclo_prueba_id') ? (int) $request->query('ciclo_prueba_id') : null;
        $casoId = $request->query('caso_prueba_id') ? (int) $request->query('caso_prueba_id') : null;
        $resultado = $request->query('resultado');
        
        $ejecuciones = $this->listarEjecuciones->ejecutar($cicloId, $casoId, $resultado);

        return response()->json([
            'mensaje' => 'Ejecuciones obtenidas correctamente.',
            'datos' => EjecucionResource::collection($ejecuciones)
        ], 200);
    }

    #[OA\Post(
        path: '/api/ejecuciones',
        operationId: 'crearEjecucion',
        description: 'Registra una nueva ejecución',
        summary: 'Crear Ejecución',
        security: [['bearerAuth' => []]],
        tags: ['Ejecuciones']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['ciclo_prueba_id', 'caso_prueba_id', 'resultado', 'fecha_ejecucion'],
            properties: [
                new OA\Property(property: 'ciclo_prueba_id', type: 'integer', example: 1),
                new OA\Property(property: 'caso_prueba_id', type: 'integer', example: 1),
                new OA\Property(property: 'sede_id', type: 'integer', example: 1),
                new OA\Property(property: 'resultado', type: 'string', example: 'paso'),
                new OA\Property(property: 'observaciones', type: 'string'),
                new OA\Property(property: 'fecha_ejecucion', type: 'string', format: 'date-time'),
                new OA\Property(property: 'duracion_segundos', type: 'integer', example: 120)
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Ejecución creada')]
    #[OA\Response(response: 422, description: 'Error validación')]
    public function store(CrearEjecucionRequest $request): JsonResponse
    {
        $dto = new CrearEjecucionDTO(
            $request->input('ciclo_prueba_id'),
            $request->input('caso_prueba_id'),
            $request->input('sede_id'),
            ResultadoEjecucion::from($request->input('resultado')),
            $request->input('observaciones'),
            new DateTime($request->input('fecha_ejecucion')),
            $request->input('duracion_segundos')
        );

        $ejecucion = $this->crearEjecucion->ejecutar($dto);

        return response()->json([
            'mensaje' => 'Ejecución registrada correctamente.',
            'datos' => new EjecucionResource($ejecucion)
        ], 201);
    }

    #[OA\Get(
        path: '/api/ejecuciones/{ejecucion}',
        operationId: 'obtenerEjecucion',
        description: 'Obtiene detalles de una ejecución',
        summary: 'Obtener Ejecución',
        security: [['bearerAuth' => []]],
        tags: ['Ejecuciones']
    )]
    #[OA\Parameter(name: 'ejecucion', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Ejecución obtenida')]
    #[OA\Response(response: 404, description: 'No encontrada')]
    public function show(int $id): JsonResponse
    {
        try {
            $ejecucion = $this->obtenerEjecucion->ejecutar($id);
            return response()->json([
                'mensaje' => 'Ejecución obtenida correctamente.',
                'datos' => new EjecucionResource($ejecucion)
            ], 200);
        } catch (EjecucionNoEncontrada $e) {
            return response()->json(['mensaje' => $e->getMessage()], 404);
        }
    }

    #[OA\Put(
        path: '/api/ejecuciones/{ejecucion}',
        operationId: 'actualizarEjecucion',
        description: 'Actualiza los datos de una ejecución (excepto el ciclo y el caso)',
        summary: 'Actualizar Ejecución',
        security: [['bearerAuth' => []]],
        tags: ['Ejecuciones']
    )]
    #[OA\Parameter(name: 'ejecucion', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['resultado', 'fecha_ejecucion'],
            properties: [
                new OA\Property(property: 'sede_id', type: 'integer', example: 1),
                new OA\Property(property: 'resultado', type: 'string', example: 'fallo'),
                new OA\Property(property: 'observaciones', type: 'string'),
                new OA\Property(property: 'fecha_ejecucion', type: 'string', format: 'date-time'),
                new OA\Property(property: 'duracion_segundos', type: 'integer', example: 150)
            ]
        )
    )]
    #[OA\Response(response: 200, description: 'Ejecución actualizada')]
    #[OA\Response(response: 404, description: 'No encontrada')]
    public function update(ActualizarEjecucionRequest $request, int $id): JsonResponse
    {
        try {
            $dto = new ActualizarEjecucionDTO(
                $id,
                $request->input('sede_id'),
                ResultadoEjecucion::from($request->input('resultado')),
                $request->input('observaciones'),
                new DateTime($request->input('fecha_ejecucion')),
                $request->input('duracion_segundos')
            );

            $ejecucion = $this->actualizarEjecucion->ejecutar($dto);

            return response()->json([
                'mensaje' => 'Ejecución actualizada correctamente.',
                'datos' => new EjecucionResource($ejecucion)
            ], 200);
        } catch (EjecucionNoEncontrada $e) {
            return response()->json(['mensaje' => $e->getMessage()], 404);
        }
    }

    #[OA\Delete(
        path: '/api/ejecuciones/{ejecucion}',
        operationId: 'eliminarEjecucion',
        description: 'Elimina una ejecución',
        summary: 'Eliminar Ejecución',
        security: [['bearerAuth' => []]],
        tags: ['Ejecuciones']
    )]
    #[OA\Parameter(name: 'ejecucion', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Ejecución eliminada')]
    #[OA\Response(response: 404, description: 'No encontrada')]
    public function destroy(int $id): JsonResponse
    {
        try {
            $this->eliminarEjecucion->ejecutar($id);
            return response()->json(['mensaje' => 'Ejecución eliminada correctamente.'], 200);
        } catch (EjecucionNoEncontrada $e) {
            return response()->json(['mensaje' => $e->getMessage()], 404);
        }
    }
}
