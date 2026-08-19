<?php

namespace App\Modulos\Versiones\Http\Controladores;

use App\Modulos\Core\Http\Controladores\Controller;
use App\Modulos\Versiones\Aplicacion\CasosDeUso\ActualizarVersion;
use App\Modulos\Versiones\Aplicacion\CasosDeUso\CrearVersion;
use App\Modulos\Versiones\Aplicacion\CasosDeUso\EliminarVersion;
use App\Modulos\Versiones\Aplicacion\CasosDeUso\ListarVersiones;
use App\Modulos\Versiones\Aplicacion\CasosDeUso\ObtenerVersion;
use App\Modulos\Versiones\Aplicacion\DTO\ActualizarVersionDTO;
use App\Modulos\Versiones\Aplicacion\DTO\CrearVersionDTO;
use App\Modulos\Versiones\Dominio\Enumeraciones\EstadoVersion;
use App\Modulos\Versiones\Dominio\Excepciones\CodigoVersionDuplicado;
use App\Modulos\Versiones\Dominio\Excepciones\VersionNoEncontrada;
use App\Modulos\Versiones\Http\Requests\ActualizarVersionRequest;
use App\Modulos\Versiones\Http\Requests\CrearVersionRequest;
use App\Modulos\Versiones\Http\Resources\VersionResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use DateTime;
use OpenApi\Attributes as OA;

class VersionController extends Controller
{
    private ListarVersiones $listarVersiones;
    private ObtenerVersion $obtenerVersion;
    private CrearVersion $crearVersion;
    private ActualizarVersion $actualizarVersion;
    private EliminarVersion $eliminarVersion;

    public function __construct(
        ListarVersiones $listarVersiones,
        ObtenerVersion $obtenerVersion,
        CrearVersion $crearVersion,
        ActualizarVersion $actualizarVersion,
        EliminarVersion $eliminarVersion
    ) {
        $this->listarVersiones = $listarVersiones;
        $this->obtenerVersion = $obtenerVersion;
        $this->crearVersion = $crearVersion;
        $this->actualizarVersion = $actualizarVersion;
        $this->eliminarVersion = $eliminarVersion;
    }

    #[OA\Get(
        path: '/api/versiones',
        operationId: 'listarVersiones',
        description: 'Obtiene la lista de todas las versiones, opcionalmente filtradas por proyecto',
        summary: 'Listar versiones',
        security: [['bearerAuth' => []]],
        tags: ['Versiones']
    )]
    #[OA\Parameter(
        name: 'proyecto_id',
        description: 'ID del proyecto para filtrar las versiones',
        in: 'query',
        required: false,
        schema: new OA\Schema(type: 'integer')
    )]
    #[OA\Response(
        response: 200,
        description: 'Lista obtenida correctamente',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'mensaje', type: 'string', example: 'Versiones obtenidas correctamente.'),
                new OA\Property(
                    property: 'datos',
                    type: 'array',
                    items: new OA\Items(
                        properties: [
                            new OA\Property(property: 'id', type: 'integer'),
                            new OA\Property(property: 'nombre', type: 'string'),
                            new OA\Property(property: 'version', type: 'string')
                        ]
                    )
                )
            ]
        )
    )]
    public function index(Request $request): JsonResponse
    {
        $proyectoId = $request->query('proyecto_id') ? (int) $request->query('proyecto_id') : null;
        $versiones = $this->listarVersiones->ejecutar($proyectoId);

        return response()->json([
            'mensaje' => 'Versiones obtenidas correctamente.',
            'datos' => VersionResource::collection($versiones)
        ], 200);
    }

    #[OA\Get(
        path: '/api/proyectos/{proyecto}/versiones',
        operationId: 'listarVersionesPorProyecto',
        description: 'Obtiene las versiones de un proyecto específico',
        summary: 'Versiones por proyecto',
        security: [['bearerAuth' => []]],
        tags: ['Versiones']
    )]
    #[OA\Parameter(
        name: 'proyecto',
        description: 'ID del proyecto',
        in: 'path',
        required: true,
        schema: new OA\Schema(type: 'integer')
    )]
    #[OA\Response(
        response: 200,
        description: 'Lista obtenida correctamente',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'mensaje', type: 'string', example: 'Versiones obtenidas correctamente.'),
                new OA\Property(
                    property: 'datos',
                    type: 'array',
                    items: new OA\Items(
                        properties: [
                            new OA\Property(property: 'id', type: 'integer'),
                            new OA\Property(property: 'nombre', type: 'string'),
                            new OA\Property(property: 'version', type: 'string')
                        ]
                    )
                )
            ]
        )
    )]
    public function porProyecto(int $proyectoId): JsonResponse
    {
        $versiones = $this->listarVersiones->ejecutar($proyectoId);

        return response()->json([
            'mensaje' => 'Versiones obtenidas correctamente.',
            'datos' => VersionResource::collection($versiones)
        ], 200);
    }

    #[OA\Post(
        path: '/api/versiones',
        operationId: 'crearVersion',
        description: 'Registra una nueva versión asociada a un proyecto',
        summary: 'Crear versión',
        security: [['bearerAuth' => []]],
        tags: ['Versiones']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['proyecto_id', 'nombre', 'version'],
            properties: [
                new OA\Property(property: 'proyecto_id', type: 'integer', example: 1),
                new OA\Property(property: 'nombre', type: 'string', example: 'Release 1.0'),
                new OA\Property(property: 'version', type: 'string', example: 'v1.0.0'),
                new OA\Property(property: 'descripcion', type: 'string', example: 'Primer lanzamiento estable'),
                new OA\Property(property: 'fecha_lanzamiento', type: 'string', format: 'date', example: '2026-10-15'),
                new OA\Property(property: 'estado', type: 'string', example: 'planificada'),
                new OA\Property(property: 'observaciones', type: 'string')
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Versión creada correctamente')]
    #[OA\Response(response: 409, description: 'Código de versión duplicado')]
    #[OA\Response(response: 422, description: 'Error de validación')]
    public function store(CrearVersionRequest $request): JsonResponse
    {
        try {
            $estadoStr = $request->input('estado', EstadoVersion::PLANIFICADA->value);
            
            $dto = new CrearVersionDTO(
                $request->input('proyecto_id'),
                $request->input('nombre'),
                $request->input('version'),
                $request->input('descripcion'),
                $request->input('fecha_lanzamiento') ? new DateTime($request->input('fecha_lanzamiento')) : null,
                EstadoVersion::from($estadoStr),
                $request->input('observaciones')
            );

            $versionObj = $this->crearVersion->ejecutar($dto);

            return response()->json([
                'mensaje' => 'Versión creada correctamente.',
                'datos' => new VersionResource($versionObj)
            ], 201);
        } catch (CodigoVersionDuplicado $e) {
            return response()->json([
                'mensaje' => $e->getMessage()
            ], 409);
        }
    }

    #[OA\Get(
        path: '/api/versiones/{version}',
        operationId: 'obtenerVersion',
        description: 'Obtiene los detalles de una versión por su ID',
        summary: 'Obtener versión',
        security: [['bearerAuth' => []]],
        tags: ['Versiones']
    )]
    #[OA\Parameter(
        name: 'version',
        description: 'ID de la versión',
        in: 'path',
        required: true,
        schema: new OA\Schema(type: 'integer')
    )]
    #[OA\Response(response: 200, description: 'Versión obtenida correctamente')]
    #[OA\Response(response: 404, description: 'Versión no encontrada')]
    public function show(int $id): JsonResponse
    {
        try {
            $versionObj = $this->obtenerVersion->ejecutar($id);

            return response()->json([
                'mensaje' => 'Versión obtenida correctamente.',
                'datos' => new VersionResource($versionObj)
            ], 200);
        } catch (VersionNoEncontrada $e) {
            return response()->json([
                'mensaje' => $e->getMessage()
            ], 404);
        }
    }

    #[OA\Put(
        path: '/api/versiones/{version}',
        operationId: 'actualizarVersion',
        description: 'Actualiza los datos de una versión existente',
        summary: 'Actualizar versión',
        security: [['bearerAuth' => []]],
        tags: ['Versiones']
    )]
    #[OA\Parameter(
        name: 'version',
        description: 'ID de la versión',
        in: 'path',
        required: true,
        schema: new OA\Schema(type: 'integer')
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['proyecto_id', 'nombre', 'version'],
            properties: [
                new OA\Property(property: 'proyecto_id', type: 'integer'),
                new OA\Property(property: 'nombre', type: 'string'),
                new OA\Property(property: 'version', type: 'string'),
                new OA\Property(property: 'descripcion', type: 'string'),
                new OA\Property(property: 'fecha_lanzamiento', type: 'string', format: 'date'),
                new OA\Property(property: 'estado', type: 'string'),
                new OA\Property(property: 'observaciones', type: 'string')
            ]
        )
    )]
    #[OA\Response(response: 200, description: 'Versión actualizada correctamente')]
    #[OA\Response(response: 404, description: 'Versión no encontrada')]
    #[OA\Response(response: 409, description: 'Código de versión duplicado')]
    #[OA\Response(response: 422, description: 'Error de validación')]
    public function update(ActualizarVersionRequest $request, int $id): JsonResponse
    {
        try {
            $estadoStr = $request->input('estado', EstadoVersion::PLANIFICADA->value);
            
            $dto = new ActualizarVersionDTO(
                $id,
                $request->input('proyecto_id'),
                $request->input('nombre'),
                $request->input('version'),
                $request->input('descripcion'),
                $request->input('fecha_lanzamiento') ? new DateTime($request->input('fecha_lanzamiento')) : null,
                EstadoVersion::from($estadoStr),
                $request->input('observaciones')
            );

            $versionObj = $this->actualizarVersion->ejecutar($dto);

            return response()->json([
                'mensaje' => 'Versión actualizada correctamente.',
                'datos' => new VersionResource($versionObj)
            ], 200);
        } catch (VersionNoEncontrada $e) {
            return response()->json([
                'mensaje' => $e->getMessage()
            ], 404);
        } catch (CodigoVersionDuplicado $e) {
            return response()->json([
                'mensaje' => $e->getMessage()
            ], 409);
        }
    }

    #[OA\Delete(
        path: '/api/versiones/{version}',
        operationId: 'eliminarVersion',
        description: 'Elimina permanentemente una versión del sistema',
        summary: 'Eliminar versión',
        security: [['bearerAuth' => []]],
        tags: ['Versiones']
    )]
    #[OA\Parameter(
        name: 'version',
        description: 'ID de la versión',
        in: 'path',
        required: true,
        schema: new OA\Schema(type: 'integer')
    )]
    #[OA\Response(response: 200, description: 'Versión eliminada correctamente')]
    #[OA\Response(response: 404, description: 'Versión no encontrada')]
    public function destroy(int $id): JsonResponse
    {
        try {
            $this->eliminarVersion->ejecutar($id);

            return response()->json([
                'mensaje' => 'Versión eliminada correctamente.'
            ], 200);
        } catch (VersionNoEncontrada $e) {
            return response()->json([
                'mensaje' => $e->getMessage()
            ], 404);
        }
    }
}
