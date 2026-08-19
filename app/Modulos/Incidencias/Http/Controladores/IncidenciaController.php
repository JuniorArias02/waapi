<?php

namespace App\Modulos\Incidencias\Http\Controladores;

use App\Modulos\Core\Http\Controladores\Controller;
use App\Modulos\Incidencias\Aplicacion\CasosDeUso\ActualizarIncidencia;
use App\Modulos\Incidencias\Aplicacion\CasosDeUso\CrearIncidencia;
use App\Modulos\Incidencias\Aplicacion\CasosDeUso\EliminarIncidencia;
use App\Modulos\Incidencias\Aplicacion\CasosDeUso\ListarIncidencias;
use App\Modulos\Incidencias\Aplicacion\CasosDeUso\ObtenerIncidencia;
use App\Modulos\Incidencias\Aplicacion\DTO\ActualizarIncidenciaDTO;
use App\Modulos\Incidencias\Aplicacion\DTO\CrearIncidenciaDTO;
use App\Modulos\Incidencias\Dominio\Enumeraciones\EstadoIncidencia;
use App\Modulos\Incidencias\Dominio\Enumeraciones\PrioridadIncidencia;
use App\Modulos\Incidencias\Dominio\Enumeraciones\SeveridadIncidencia;
use App\Modulos\Incidencias\Dominio\Excepciones\CodigoIncidenciaDuplicado;
use App\Modulos\Incidencias\Dominio\Excepciones\IncidenciaNoEncontrada;
use App\Modulos\Incidencias\Http\Requests\ActualizarIncidenciaRequest;
use App\Modulos\Incidencias\Http\Requests\CrearIncidenciaRequest;
use App\Modulos\Incidencias\Http\Resources\IncidenciaResource;
use DateTime;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class IncidenciaController extends Controller
{
    private ListarIncidencias $listarIncidencias;
    private ObtenerIncidencia $obtenerIncidencia;
    private CrearIncidencia $crearIncidencia;
    private ActualizarIncidencia $actualizarIncidencia;
    private EliminarIncidencia $eliminarIncidencia;

    public function __construct(
        ListarIncidencias $listarIncidencias,
        ObtenerIncidencia $obtenerIncidencia,
        CrearIncidencia $crearIncidencia,
        ActualizarIncidencia $actualizarIncidencia,
        EliminarIncidencia $eliminarIncidencia
    ) {
        $this->listarIncidencias = $listarIncidencias;
        $this->obtenerIncidencia = $obtenerIncidencia;
        $this->crearIncidencia = $crearIncidencia;
        $this->actualizarIncidencia = $actualizarIncidencia;
        $this->eliminarIncidencia = $eliminarIncidencia;
    }

    #[OA\Get(
        path: '/api/incidencias',
        operationId: 'listarIncidencias',
        description: 'Obtiene la lista de incidencias (bugs)',
        summary: 'Listar Incidencias',
        security: [['bearerAuth' => []]],
        tags: ['Incidencias']
    )]
    #[OA\Parameter(name: 'proyecto_id', in: 'query', required: false, schema: new OA\Schema(type: 'integer'))]
    #[OA\Parameter(name: 'ejecucion_id', in: 'query', required: false, schema: new OA\Schema(type: 'integer'))]
    #[OA\Parameter(name: 'estado', in: 'query', required: false, schema: new OA\Schema(type: 'string'))]
    #[OA\Response(response: 200, description: 'Lista obtenida correctamente')]
    public function index(Request $request): JsonResponse
    {
        $proyectoId = $request->query('proyecto_id') ? (int) $request->query('proyecto_id') : null;
        $ejecucionId = $request->query('ejecucion_id') ? (int) $request->query('ejecucion_id') : null;
        $estado = $request->query('estado');
        
        $incidencias = $this->listarIncidencias->ejecutar($proyectoId, $ejecucionId, $estado);

        return response()->json([
            'mensaje' => 'Incidencias obtenidas correctamente.',
            'datos' => IncidenciaResource::collection($incidencias)
        ], 200);
    }

    #[OA\Post(
        path: '/api/incidencias',
        operationId: 'crearIncidencia',
        description: 'Registra una nueva incidencia con etiquetas opcionales',
        summary: 'Crear Incidencia',
        security: [['bearerAuth' => []]],
        tags: ['Incidencias']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['proyecto_id', 'codigo', 'titulo', 'descripcion', 'severidad', 'prioridad', 'fecha_reporte'],
            properties: [
                new OA\Property(property: 'proyecto_id', type: 'integer'),
                new OA\Property(property: 'requerimiento_id', type: 'integer'),
                new OA\Property(property: 'caso_prueba_id', type: 'integer'),
                new OA\Property(property: 'ejecucion_id', type: 'integer'),
                new OA\Property(property: 'sede_id', type: 'integer'),
                new OA\Property(property: 'codigo', type: 'string', example: 'BUG-001'),
                new OA\Property(property: 'titulo', type: 'string', example: 'Error en login'),
                new OA\Property(property: 'descripcion', type: 'string'),
                new OA\Property(property: 'pasos_reproduccion', type: 'string'),
                new OA\Property(property: 'resultado_esperado', type: 'string'),
                new OA\Property(property: 'resultado_obtenido', type: 'string'),
                new OA\Property(property: 'severidad', type: 'string', example: 'mayor'),
                new OA\Property(property: 'prioridad', type: 'string', example: 'alta'),
                new OA\Property(property: 'estado', type: 'string', example: 'nueva'),
                new OA\Property(property: 'fecha_reporte', type: 'string', format: 'date-time'),
                new OA\Property(property: 'etiquetas', type: 'array', items: new OA\Items(type: 'string', example: 'UI'))
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Incidencia creada')]
    #[OA\Response(response: 422, description: 'Error validación o código duplicado')]
    public function store(CrearIncidenciaRequest $request): JsonResponse
    {
        try {
            $estadoStr = $request->input('estado', EstadoIncidencia::NUEVA->value);

            $dto = new CrearIncidenciaDTO(
                $request->input('proyecto_id'),
                $request->input('requerimiento_id'),
                $request->input('caso_prueba_id'),
                $request->input('ejecucion_id'),
                $request->input('sede_id'),
                $request->input('codigo'),
                $request->input('titulo'),
                $request->input('descripcion'),
                $request->input('pasos_reproduccion'),
                $request->input('resultado_esperado'),
                $request->input('resultado_obtenido'),
                SeveridadIncidencia::from($request->input('severidad')),
                PrioridadIncidencia::from($request->input('prioridad')),
                EstadoIncidencia::from($estadoStr),
                new DateTime($request->input('fecha_reporte')),
                $request->input('fecha_resolucion') ? new DateTime($request->input('fecha_resolucion')) : null,
                $request->input('solucion_aplicada'),
                $request->input('observaciones'),
                $request->input('etiquetas', [])
            );

            $incidencia = $this->crearIncidencia->ejecutar($dto);

            return response()->json([
                'mensaje' => 'Incidencia registrada correctamente.',
                'datos' => new IncidenciaResource($incidencia)
            ], 201);
        } catch (CodigoIncidenciaDuplicado $e) {
            return response()->json(['mensaje' => $e->getMessage()], 422);
        }
    }

    #[OA\Get(
        path: '/api/incidencias/{incidencia}',
        operationId: 'obtenerIncidencia',
        description: 'Obtiene detalles de una incidencia',
        summary: 'Obtener Incidencia',
        security: [['bearerAuth' => []]],
        tags: ['Incidencias']
    )]
    #[OA\Parameter(name: 'incidencia', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Incidencia obtenida')]
    #[OA\Response(response: 404, description: 'No encontrada')]
    public function show(int $id): JsonResponse
    {
        try {
            $incidencia = $this->obtenerIncidencia->ejecutar($id);
            return response()->json([
                'mensaje' => 'Incidencia obtenida correctamente.',
                'datos' => new IncidenciaResource($incidencia)
            ], 200);
        } catch (IncidenciaNoEncontrada $e) {
            return response()->json(['mensaje' => $e->getMessage()], 404);
        }
    }

    #[OA\Put(
        path: '/api/incidencias/{incidencia}',
        operationId: 'actualizarIncidencia',
        description: 'Actualiza los datos de una incidencia y sobreescribe sus etiquetas',
        summary: 'Actualizar Incidencia',
        security: [['bearerAuth' => []]],
        tags: ['Incidencias']
    )]
    #[OA\Parameter(name: 'incidencia', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['titulo', 'descripcion', 'severidad', 'prioridad', 'estado'],
            properties: [
                new OA\Property(property: 'titulo', type: 'string'),
                new OA\Property(property: 'descripcion', type: 'string'),
                new OA\Property(property: 'severidad', type: 'string'),
                new OA\Property(property: 'prioridad', type: 'string'),
                new OA\Property(property: 'estado', type: 'string'),
                new OA\Property(property: 'fecha_resolucion', type: 'string', format: 'date-time'),
                new OA\Property(property: 'etiquetas', type: 'array', items: new OA\Items(type: 'string'))
            ]
        )
    )]
    #[OA\Response(response: 200, description: 'Incidencia actualizada')]
    #[OA\Response(response: 404, description: 'No encontrada')]
    public function update(ActualizarIncidenciaRequest $request, int $id): JsonResponse
    {
        try {
            $dto = new ActualizarIncidenciaDTO(
                $id,
                $request->input('titulo'),
                $request->input('descripcion'),
                $request->input('pasos_reproduccion'),
                $request->input('resultado_esperado'),
                $request->input('resultado_obtenido'),
                SeveridadIncidencia::from($request->input('severidad')),
                PrioridadIncidencia::from($request->input('prioridad')),
                EstadoIncidencia::from($request->input('estado')),
                $request->input('fecha_resolucion') ? new DateTime($request->input('fecha_resolucion')) : null,
                $request->input('solucion_aplicada'),
                $request->input('observaciones'),
                $request->input('etiquetas', [])
            );

            $incidencia = $this->actualizarIncidencia->ejecutar($dto);

            return response()->json([
                'mensaje' => 'Incidencia actualizada correctamente.',
                'datos' => new IncidenciaResource($incidencia)
            ], 200);
        } catch (IncidenciaNoEncontrada $e) {
            return response()->json(['mensaje' => $e->getMessage()], 404);
        }
    }

    #[OA\Delete(
        path: '/api/incidencias/{incidencia}',
        operationId: 'eliminarIncidencia',
        description: 'Elimina una incidencia',
        summary: 'Eliminar Incidencia',
        security: [['bearerAuth' => []]],
        tags: ['Incidencias']
    )]
    #[OA\Parameter(name: 'incidencia', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Incidencia eliminada')]
    #[OA\Response(response: 404, description: 'No encontrada')]
    public function destroy(int $id): JsonResponse
    {
        try {
            $this->eliminarIncidencia->ejecutar($id);
            return response()->json(['mensaje' => 'Incidencia eliminada correctamente.'], 200);
        } catch (IncidenciaNoEncontrada $e) {
            return response()->json(['mensaje' => $e->getMessage()], 404);
        }
    }
}
