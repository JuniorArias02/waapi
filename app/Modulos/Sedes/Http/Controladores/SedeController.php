<?php

namespace App\Modulos\Sedes\Http\Controladores;

use App\Modulos\Core\Http\Controladores\Controller;
use App\Modulos\Sedes\Aplicacion\CasosDeUso\ActualizarSede;
use App\Modulos\Sedes\Aplicacion\CasosDeUso\CrearSede;
use App\Modulos\Sedes\Aplicacion\CasosDeUso\EliminarSede;
use App\Modulos\Sedes\Aplicacion\CasosDeUso\ListarSedes;
use App\Modulos\Sedes\Aplicacion\CasosDeUso\ObtenerSede;
use App\Modulos\Sedes\Aplicacion\DTO\ActualizarSedeDTO;
use App\Modulos\Sedes\Aplicacion\DTO\CrearSedeDTO;
use App\Modulos\Sedes\Dominio\Excepciones\CodigoSedeDuplicado;
use App\Modulos\Sedes\Dominio\Excepciones\SedeNoEncontrada;
use App\Modulos\Sedes\Http\Requests\ActualizarSedeRequest;
use App\Modulos\Sedes\Http\Requests\CrearSedeRequest;
use App\Modulos\Sedes\Http\Resources\SedeResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class SedeController extends Controller
{
    private ListarSedes $listarSedes;
    private ObtenerSede $obtenerSede;
    private CrearSede $crearSede;
    private ActualizarSede $actualizarSede;
    private EliminarSede $eliminarSede;

    public function __construct(
        ListarSedes $listarSedes,
        ObtenerSede $obtenerSede,
        CrearSede $crearSede,
        ActualizarSede $actualizarSede,
        EliminarSede $eliminarSede
    ) {
        $this->listarSedes = $listarSedes;
        $this->obtenerSede = $obtenerSede;
        $this->crearSede = $crearSede;
        $this->actualizarSede = $actualizarSede;
        $this->eliminarSede = $eliminarSede;
    }

    #[OA\Get(
        path: '/api/sedes',
        operationId: 'listarSedes',
        description: 'Obtiene la lista de todas las sedes, opcionalmente filtradas por proyecto',
        summary: 'Listar sedes',
        security: [['bearerAuth' => []]],
        tags: ['Sedes']
    )]
    #[OA\Parameter(
        name: 'proyecto_id',
        description: 'ID del proyecto para filtrar las sedes',
        in: 'query',
        required: false,
        schema: new OA\Schema(type: 'integer')
    )]
    #[OA\Response(
        response: 200,
        description: 'Lista obtenida correctamente',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'mensaje', type: 'string', example: 'Sedes obtenidas correctamente.'),
                new OA\Property(
                    property: 'datos',
                    type: 'array',
                    items: new OA\Items(
                        properties: [
                            new OA\Property(property: 'id', type: 'integer'),
                            new OA\Property(property: 'nombre', type: 'string'),
                            new OA\Property(property: 'codigo', type: 'string')
                        ]
                    )
                )
            ]
        )
    )]
    public function index(Request $request): JsonResponse
    {
        $proyectoId = $request->query('proyecto_id') ? (int) $request->query('proyecto_id') : null;
        $sedes = $this->listarSedes->ejecutar($proyectoId);

        return response()->json([
            'mensaje' => 'Sedes obtenidas correctamente.',
            'datos' => SedeResource::collection($sedes)
        ], 200);
    }

    #[OA\Post(
        path: '/api/sedes',
        operationId: 'crearSede',
        description: 'Registra una nueva sede asociada a un proyecto',
        summary: 'Crear sede',
        security: [['bearerAuth' => []]],
        tags: ['Sedes']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['proyecto_id', 'nombre', 'codigo'],
            properties: [
                new OA\Property(property: 'proyecto_id', type: 'integer', example: 1),
                new OA\Property(property: 'nombre', type: 'string', example: 'Sede Principal Norte'),
                new OA\Property(property: 'codigo', type: 'string', example: 'SED-NORTE-01'),
                new OA\Property(property: 'direccion', type: 'string', example: 'Calle 100 # 15-20'),
                new OA\Property(property: 'ciudad', type: 'string', example: 'Bogotá'),
                new OA\Property(property: 'departamento', type: 'string', example: 'Cundinamarca'),
                new OA\Property(property: 'contacto', type: 'string', example: 'María López'),
                new OA\Property(property: 'telefono', type: 'string', example: '+57 300 1234567'),
                new OA\Property(property: 'observaciones', type: 'string', example: 'Sede administrativa'),
                new OA\Property(property: 'activo', type: 'boolean', example: true)
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Sede creada correctamente')]
    #[OA\Response(response: 409, description: 'Código de sede duplicado')]
    #[OA\Response(response: 422, description: 'Error de validación')]
    public function store(CrearSedeRequest $request): JsonResponse
    {
        try {
            // Asumimos true por defecto si no lo envían
            $activo = $request->has('activo') ? filter_var($request->input('activo'), FILTER_VALIDATE_BOOLEAN) : true;
            
            $dto = new CrearSedeDTO(
                $request->input('proyecto_id'),
                $request->input('nombre'),
                $request->input('codigo'),
                $request->input('direccion'),
                $request->input('ciudad'),
                $request->input('departamento'),
                $request->input('contacto'),
                $request->input('telefono'),
                $request->input('observaciones'),
                $activo
            );

            $sede = $this->crearSede->ejecutar($dto);

            return response()->json([
                'mensaje' => 'Sede creada correctamente.',
                'datos' => new SedeResource($sede)
            ], 201);
        } catch (CodigoSedeDuplicado $e) {
            return response()->json([
                'mensaje' => $e->getMessage()
            ], 409);
        }
    }

    #[OA\Get(
        path: '/api/sedes/{sede}',
        operationId: 'obtenerSede',
        description: 'Obtiene los detalles de una sede por su ID',
        summary: 'Obtener sede',
        security: [['bearerAuth' => []]],
        tags: ['Sedes']
    )]
    #[OA\Parameter(
        name: 'sede',
        description: 'ID de la sede',
        in: 'path',
        required: true,
        schema: new OA\Schema(type: 'integer')
    )]
    #[OA\Response(response: 200, description: 'Sede obtenida correctamente')]
    #[OA\Response(response: 404, description: 'Sede no encontrada')]
    public function show(int $id): JsonResponse
    {
        try {
            $sede = $this->obtenerSede->ejecutar($id);

            return response()->json([
                'mensaje' => 'Sede obtenida correctamente.',
                'datos' => new SedeResource($sede)
            ], 200);
        } catch (SedeNoEncontrada $e) {
            return response()->json([
                'mensaje' => $e->getMessage()
            ], 404);
        }
    }

    #[OA\Put(
        path: '/api/sedes/{sede}',
        operationId: 'actualizarSede',
        description: 'Actualiza los datos de una sede existente',
        summary: 'Actualizar sede',
        security: [['bearerAuth' => []]],
        tags: ['Sedes']
    )]
    #[OA\Parameter(
        name: 'sede',
        description: 'ID de la sede',
        in: 'path',
        required: true,
        schema: new OA\Schema(type: 'integer')
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['proyecto_id', 'nombre', 'codigo'],
            properties: [
                new OA\Property(property: 'proyecto_id', type: 'integer'),
                new OA\Property(property: 'nombre', type: 'string'),
                new OA\Property(property: 'codigo', type: 'string'),
                new OA\Property(property: 'direccion', type: 'string'),
                new OA\Property(property: 'ciudad', type: 'string'),
                new OA\Property(property: 'departamento', type: 'string'),
                new OA\Property(property: 'contacto', type: 'string'),
                new OA\Property(property: 'telefono', type: 'string'),
                new OA\Property(property: 'observaciones', type: 'string'),
                new OA\Property(property: 'activo', type: 'boolean')
            ]
        )
    )]
    #[OA\Response(response: 200, description: 'Sede actualizada correctamente')]
    #[OA\Response(response: 404, description: 'Sede no encontrada')]
    #[OA\Response(response: 409, description: 'Código de sede duplicado')]
    #[OA\Response(response: 422, description: 'Error de validación')]
    public function update(ActualizarSedeRequest $request, int $id): JsonResponse
    {
        try {
            $activo = $request->has('activo') ? filter_var($request->input('activo'), FILTER_VALIDATE_BOOLEAN) : true;
            
            $dto = new ActualizarSedeDTO(
                $id,
                $request->input('proyecto_id'),
                $request->input('nombre'),
                $request->input('codigo'),
                $request->input('direccion'),
                $request->input('ciudad'),
                $request->input('departamento'),
                $request->input('contacto'),
                $request->input('telefono'),
                $request->input('observaciones'),
                $activo
            );

            $sede = $this->actualizarSede->ejecutar($dto);

            return response()->json([
                'mensaje' => 'Sede actualizada correctamente.',
                'datos' => new SedeResource($sede)
            ], 200);
        } catch (SedeNoEncontrada $e) {
            return response()->json([
                'mensaje' => $e->getMessage()
            ], 404);
        } catch (CodigoSedeDuplicado $e) {
            return response()->json([
                'mensaje' => $e->getMessage()
            ], 409);
        }
    }

    #[OA\Delete(
        path: '/api/sedes/{sede}',
        operationId: 'eliminarSede',
        description: 'Elimina permanentemente una sede del sistema',
        summary: 'Eliminar sede',
        security: [['bearerAuth' => []]],
        tags: ['Sedes']
    )]
    #[OA\Parameter(
        name: 'sede',
        description: 'ID de la sede',
        in: 'path',
        required: true,
        schema: new OA\Schema(type: 'integer')
    )]
    #[OA\Response(response: 200, description: 'Sede eliminada correctamente')]
    #[OA\Response(response: 404, description: 'Sede no encontrada')]
    public function destroy(int $id): JsonResponse
    {
        try {
            $this->eliminarSede->ejecutar($id);

            return response()->json([
                'mensaje' => 'Sede eliminada correctamente.'
            ], 200);
        } catch (SedeNoEncontrada $e) {
            return response()->json([
                'mensaje' => $e->getMessage()
            ], 404);
        }
    }
}
