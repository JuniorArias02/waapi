<?php

namespace App\Modulos\Requerimientos\Http\Controladores;

use App\Modulos\Core\Http\Controladores\Controller;
use App\Modulos\Requerimientos\Aplicacion\CasosDeUso\ActualizarRequerimiento;
use App\Modulos\Requerimientos\Aplicacion\CasosDeUso\CrearRequerimiento;
use App\Modulos\Requerimientos\Aplicacion\CasosDeUso\EliminarRequerimiento;
use App\Modulos\Requerimientos\Aplicacion\CasosDeUso\ListarRequerimientos;
use App\Modulos\Requerimientos\Aplicacion\CasosDeUso\ObtenerRequerimiento;
use App\Modulos\Requerimientos\Aplicacion\DTO\ActualizarRequerimientoDTO;
use App\Modulos\Requerimientos\Aplicacion\DTO\CrearRequerimientoDTO;
use App\Modulos\Requerimientos\Dominio\Enumeraciones\EstadoRequerimiento;
use App\Modulos\Requerimientos\Dominio\Enumeraciones\Prioridad;
use App\Modulos\Requerimientos\Dominio\Enumeraciones\TipoRequerimiento;
use App\Modulos\Requerimientos\Dominio\Excepciones\CodigoRequerimientoDuplicado;
use App\Modulos\Requerimientos\Dominio\Excepciones\RequerimientoNoEncontrado;
use App\Modulos\Requerimientos\Http\Requests\ActualizarRequerimientoRequest;
use App\Modulos\Requerimientos\Http\Requests\CrearRequerimientoRequest;
use App\Modulos\Requerimientos\Http\Resources\RequerimientoResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use DateTime;
use OpenApi\Attributes as OA;

class RequerimientoController extends Controller
{
    private ListarRequerimientos $listarRequerimientos;
    private ObtenerRequerimiento $obtenerRequerimiento;
    private CrearRequerimiento $crearRequerimiento;
    private ActualizarRequerimiento $actualizarRequerimiento;
    private EliminarRequerimiento $eliminarRequerimiento;

    public function __construct(
        ListarRequerimientos $listarRequerimientos,
        ObtenerRequerimiento $obtenerRequerimiento,
        CrearRequerimiento $crearRequerimiento,
        ActualizarRequerimiento $actualizarRequerimiento,
        EliminarRequerimiento $eliminarRequerimiento
    ) {
        $this->listarRequerimientos = $listarRequerimientos;
        $this->obtenerRequerimiento = $obtenerRequerimiento;
        $this->crearRequerimiento = $crearRequerimiento;
        $this->actualizarRequerimiento = $actualizarRequerimiento;
        $this->eliminarRequerimiento = $eliminarRequerimiento;
    }

    #[OA\Get(
        path: '/api/requerimientos',
        operationId: 'listarRequerimientos',
        description: 'Obtiene la lista de todos los requerimientos',
        summary: 'Listar requerimientos',
        security: [['bearerAuth' => []]],
        tags: ['Requerimientos']
    )]
    #[OA\Parameter(
        name: 'proyecto_id',
        description: 'ID del proyecto para filtrar los requerimientos',
        in: 'query',
        required: false,
        schema: new OA\Schema(type: 'integer')
    )]
    #[OA\Response(
        response: 200,
        description: 'Lista obtenida correctamente',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'mensaje', type: 'string', example: 'Requerimientos obtenidos correctamente.'),
                new OA\Property(
                    property: 'datos',
                    type: 'array',
                    items: new OA\Items(
                        properties: [
                            new OA\Property(property: 'id', type: 'integer'),
                            new OA\Property(property: 'codigo', type: 'string'),
                            new OA\Property(property: 'titulo', type: 'string')
                        ]
                    )
                )
            ]
        )
    )]
    public function index(Request $request): JsonResponse
    {
        $proyectoId = $request->query('proyecto_id') ? (int) $request->query('proyecto_id') : null;
        $requerimientos = $this->listarRequerimientos->ejecutar($proyectoId);

        return response()->json([
            'mensaje' => 'Requerimientos obtenidos correctamente.',
            'datos' => RequerimientoResource::collection($requerimientos)
        ], 200);
    }

    #[OA\Post(
        path: '/api/requerimientos',
        operationId: 'crearRequerimiento',
        description: 'Registra un nuevo requerimiento en el sistema',
        summary: 'Crear requerimiento',
        security: [['bearerAuth' => []]],
        tags: ['Requerimientos']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['proyecto_id', 'codigo', 'titulo', 'tipo', 'prioridad'],
            properties: [
                new OA\Property(property: 'proyecto_id', type: 'integer', example: 1),
                new OA\Property(property: 'sede_id', type: 'integer', example: null),
                new OA\Property(property: 'codigo', type: 'string', example: 'REQ-001'),
                new OA\Property(property: 'titulo', type: 'string', example: 'Agregar botón de exportar'),
                new OA\Property(property: 'descripcion', type: 'string', example: 'El usuario debe poder exportar a PDF.'),
                new OA\Property(property: 'tipo', type: 'string', example: 'mejora'),
                new OA\Property(property: 'prioridad', type: 'string', example: 'media'),
                new OA\Property(property: 'estado', type: 'string', example: 'pendiente'),
                new OA\Property(property: 'solicitante', type: 'string', example: 'Juan Pérez'),
                new OA\Property(property: 'fecha_solicitud', type: 'string', format: 'date', example: '2026-09-01'),
                new OA\Property(property: 'fecha_resolucion', type: 'string', format: 'date'),
                new OA\Property(property: 'observaciones', type: 'string')
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Requerimiento creado correctamente')]
    #[OA\Response(response: 409, description: 'Código de requerimiento duplicado en este proyecto')]
    #[OA\Response(response: 422, description: 'Error de validación')]
    public function store(CrearRequerimientoRequest $request): JsonResponse
    {
        try {
            $estadoStr = $request->input('estado', EstadoRequerimiento::PENDIENTE->value);
            
            $dto = new CrearRequerimientoDTO(
                $request->input('proyecto_id'),
                $request->input('sede_id'),
                $request->input('codigo'),
                $request->input('titulo'),
                $request->input('descripcion'),
                TipoRequerimiento::from($request->input('tipo')),
                Prioridad::from($request->input('prioridad')),
                EstadoRequerimiento::from($estadoStr),
                $request->input('solicitante'),
                $request->input('fecha_solicitud') ? new DateTime($request->input('fecha_solicitud')) : null,
                $request->input('fecha_resolucion') ? new DateTime($request->input('fecha_resolucion')) : null,
                $request->input('observaciones')
            );

            $requerimiento = $this->crearRequerimiento->ejecutar($dto);

            return response()->json([
                'mensaje' => 'Requerimiento creado correctamente.',
                'datos' => new RequerimientoResource($requerimiento)
            ], 201);
        } catch (CodigoRequerimientoDuplicado $e) {
            return response()->json([
                'mensaje' => $e->getMessage()
            ], 409);
        }
    }

    #[OA\Get(
        path: '/api/requerimientos/{requerimiento}',
        operationId: 'obtenerRequerimiento',
        description: 'Obtiene los detalles de un requerimiento por su ID',
        summary: 'Obtener requerimiento',
        security: [['bearerAuth' => []]],
        tags: ['Requerimientos']
    )]
    #[OA\Parameter(
        name: 'requerimiento',
        description: 'ID del requerimiento',
        in: 'path',
        required: true,
        schema: new OA\Schema(type: 'integer')
    )]
    #[OA\Response(response: 200, description: 'Requerimiento obtenido correctamente')]
    #[OA\Response(response: 404, description: 'Requerimiento no encontrado')]
    public function show(int $id): JsonResponse
    {
        try {
            $requerimiento = $this->obtenerRequerimiento->ejecutar($id);

            return response()->json([
                'mensaje' => 'Requerimiento obtenido correctamente.',
                'datos' => new RequerimientoResource($requerimiento)
            ], 200);
        } catch (RequerimientoNoEncontrado $e) {
            return response()->json([
                'mensaje' => $e->getMessage()
            ], 404);
        }
    }

    #[OA\Put(
        path: '/api/requerimientos/{requerimiento}',
        operationId: 'actualizarRequerimiento',
        description: 'Actualiza los datos de un requerimiento existente',
        summary: 'Actualizar requerimiento',
        security: [['bearerAuth' => []]],
        tags: ['Requerimientos']
    )]
    #[OA\Parameter(
        name: 'requerimiento',
        description: 'ID del requerimiento',
        in: 'path',
        required: true,
        schema: new OA\Schema(type: 'integer')
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['proyecto_id', 'codigo', 'titulo', 'tipo', 'prioridad'],
            properties: [
                new OA\Property(property: 'proyecto_id', type: 'integer'),
                new OA\Property(property: 'sede_id', type: 'integer', example: null),
                new OA\Property(property: 'codigo', type: 'string'),
                new OA\Property(property: 'titulo', type: 'string'),
                new OA\Property(property: 'descripcion', type: 'string'),
                new OA\Property(property: 'tipo', type: 'string'),
                new OA\Property(property: 'prioridad', type: 'string'),
                new OA\Property(property: 'estado', type: 'string'),
                new OA\Property(property: 'solicitante', type: 'string'),
                new OA\Property(property: 'fecha_solicitud', type: 'string', format: 'date'),
                new OA\Property(property: 'fecha_resolucion', type: 'string', format: 'date'),
                new OA\Property(property: 'observaciones', type: 'string')
            ]
        )
    )]
    #[OA\Response(response: 200, description: 'Requerimiento actualizado correctamente')]
    #[OA\Response(response: 404, description: 'Requerimiento no encontrado')]
    #[OA\Response(response: 409, description: 'Código de requerimiento duplicado')]
    #[OA\Response(response: 422, description: 'Error de validación')]
    public function update(ActualizarRequerimientoRequest $request, int $id): JsonResponse
    {
        try {
            $estadoStr = $request->input('estado', EstadoRequerimiento::PENDIENTE->value);
            
            $dto = new ActualizarRequerimientoDTO(
                $id,
                $request->input('proyecto_id'),
                $request->input('sede_id'),
                $request->input('codigo'),
                $request->input('titulo'),
                $request->input('descripcion'),
                TipoRequerimiento::from($request->input('tipo')),
                Prioridad::from($request->input('prioridad')),
                EstadoRequerimiento::from($estadoStr),
                $request->input('solicitante'),
                $request->input('fecha_solicitud') ? new DateTime($request->input('fecha_solicitud')) : null,
                $request->input('fecha_resolucion') ? new DateTime($request->input('fecha_resolucion')) : null,
                $request->input('observaciones')
            );

            $requerimiento = $this->actualizarRequerimiento->ejecutar($dto);

            return response()->json([
                'mensaje' => 'Requerimiento actualizado correctamente.',
                'datos' => new RequerimientoResource($requerimiento)
            ], 200);
        } catch (RequerimientoNoEncontrado $e) {
            return response()->json([
                'mensaje' => $e->getMessage()
            ], 404);
        } catch (CodigoRequerimientoDuplicado $e) {
            return response()->json([
                'mensaje' => $e->getMessage()
            ], 409);
        }
    }

    #[OA\Delete(
        path: '/api/requerimientos/{requerimiento}',
        operationId: 'eliminarRequerimiento',
        description: 'Elimina un requerimiento del sistema',
        summary: 'Eliminar requerimiento',
        security: [['bearerAuth' => []]],
        tags: ['Requerimientos']
    )]
    #[OA\Parameter(
        name: 'requerimiento',
        description: 'ID del requerimiento',
        in: 'path',
        required: true,
        schema: new OA\Schema(type: 'integer')
    )]
    #[OA\Response(response: 200, description: 'Requerimiento eliminado correctamente')]
    #[OA\Response(response: 404, description: 'Requerimiento no encontrado')]
    public function destroy(int $id): JsonResponse
    {
        try {
            $this->eliminarRequerimiento->ejecutar($id);

            return response()->json([
                'mensaje' => 'Requerimiento eliminado correctamente.'
            ], 200);
        } catch (RequerimientoNoEncontrado $e) {
            return response()->json([
                'mensaje' => $e->getMessage()
            ], 404);
        }
    }
}
