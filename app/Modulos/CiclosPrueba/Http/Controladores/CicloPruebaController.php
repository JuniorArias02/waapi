<?php

namespace App\Modulos\CiclosPrueba\Http\Controladores;

use App\Modulos\Core\Http\Controladores\Controller;
use App\Modulos\CiclosPrueba\Aplicacion\CasosDeUso\ActualizarCicloPrueba;
use App\Modulos\CiclosPrueba\Aplicacion\CasosDeUso\CrearCicloPrueba;
use App\Modulos\CiclosPrueba\Aplicacion\CasosDeUso\EliminarCicloPrueba;
use App\Modulos\CiclosPrueba\Aplicacion\CasosDeUso\ListarCiclosPrueba;
use App\Modulos\CiclosPrueba\Aplicacion\CasosDeUso\ObtenerCicloPrueba;
use App\Modulos\CiclosPrueba\Aplicacion\DTO\ActividadDTO;
use App\Modulos\CiclosPrueba\Aplicacion\DTO\ActualizarCicloPruebaDTO;
use App\Modulos\CiclosPrueba\Aplicacion\DTO\CrearCicloPruebaDTO;
use App\Modulos\CiclosPrueba\Dominio\Enumeraciones\EstadoCicloPrueba;
use App\Modulos\CiclosPrueba\Dominio\Enumeraciones\ResultadoActividadCiclo;
use App\Modulos\CiclosPrueba\Dominio\Enumeraciones\TipoActividadCiclo;
use App\Modulos\CiclosPrueba\Dominio\Enumeraciones\TipoCicloPrueba;
use App\Modulos\CiclosPrueba\Dominio\Excepciones\CicloPruebaNoEncontrado;
use App\Modulos\CiclosPrueba\Http\Requests\ActualizarCicloPruebaRequest;
use App\Modulos\CiclosPrueba\Http\Requests\CrearCicloPruebaRequest;
use App\Modulos\CiclosPrueba\Http\Resources\CicloPruebaResource;
use DateTime;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class CicloPruebaController extends Controller
{
    private ListarCiclosPrueba $listarCiclosPrueba;
    private ObtenerCicloPrueba $obtenerCicloPrueba;
    private CrearCicloPrueba $crearCicloPrueba;
    private ActualizarCicloPrueba $actualizarCicloPrueba;
    private EliminarCicloPrueba $eliminarCicloPrueba;

    public function __construct(
        ListarCiclosPrueba $listarCiclosPrueba,
        ObtenerCicloPrueba $obtenerCicloPrueba,
        CrearCicloPrueba $crearCicloPrueba,
        ActualizarCicloPrueba $actualizarCicloPrueba,
        EliminarCicloPrueba $eliminarCicloPrueba
    ) {
        $this->listarCiclosPrueba = $listarCiclosPrueba;
        $this->obtenerCicloPrueba = $obtenerCicloPrueba;
        $this->crearCicloPrueba = $crearCicloPrueba;
        $this->actualizarCicloPrueba = $actualizarCicloPrueba;
        $this->eliminarCicloPrueba = $eliminarCicloPrueba;
    }

    #[OA\Get(
        path: '/api/ciclos-prueba',
        operationId: 'listarCiclosPrueba',
        description: 'Obtiene la lista de ciclos de prueba',
        summary: 'Listar Ciclos de Prueba',
        security: [['bearerAuth' => []]],
        tags: ['Ciclos de Prueba']
    )]
    #[OA\Parameter(name: 'proyecto_id', in: 'query', required: false, schema: new OA\Schema(type: 'integer'))]
    #[OA\Parameter(name: 'version_id', in: 'query', required: false, schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Lista obtenida correctamente')]
    public function index(Request $request): JsonResponse
    {
        $proyectoId = $request->query('proyecto_id') ? (int) $request->query('proyecto_id') : null;
        $versionId = $request->query('version_id') ? (int) $request->query('version_id') : null;
        
        $ciclos = $this->listarCiclosPrueba->ejecutar($proyectoId, $versionId);

        return response()->json([
            'mensaje' => 'Ciclos de prueba obtenidos correctamente.',
            'datos' => CicloPruebaResource::collection($ciclos)
        ], 200);
    }

    #[OA\Post(
        path: '/api/ciclos-prueba',
        operationId: 'crearCicloPrueba',
        description: 'Registra un ciclo de prueba y sus actividades opcionales',
        summary: 'Crear Ciclo de Prueba',
        security: [['bearerAuth' => []]],
        tags: ['Ciclos de Prueba']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['proyecto_id', 'nombre'],
            properties: [
                new OA\Property(property: 'proyecto_id', type: 'integer', example: 1),
                new OA\Property(property: 'version_id', type: 'integer'),
                new OA\Property(property: 'nombre', type: 'string', example: 'Regresión v1.0'),
                new OA\Property(property: 'descripcion', type: 'string'),
                new OA\Property(property: 'tipo', type: 'string', example: 'regresion'),
                new OA\Property(property: 'estado', type: 'string', example: 'planificado'),
                new OA\Property(property: 'fecha_inicio', type: 'string', format: 'date-time'),
                new OA\Property(property: 'fecha_fin', type: 'string', format: 'date-time'),
                new OA\Property(property: 'objetivo', type: 'string'),
                new OA\Property(property: 'alcance', type: 'string'),
                new OA\Property(property: 'conclusion', type: 'string'),
                new OA\Property(property: 'observaciones', type: 'string'),
                new OA\Property(
                    property: 'actividades',
                    type: 'array',
                    items: new OA\Items(
                        properties: [
                            new OA\Property(property: 'orden', type: 'integer', example: 1),
                            new OA\Property(property: 'titulo', type: 'string', example: 'Setup entorno'),
                            new OA\Property(property: 'descripcion', type: 'string'),
                            new OA\Property(property: 'tipo', type: 'string', example: 'configuracion'),
                            new OA\Property(property: 'resultado', type: 'string', example: 'pendiente')
                        ]
                    )
                )
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Ciclo creado')]
    #[OA\Response(response: 422, description: 'Error validación')]
    public function store(CrearCicloPruebaRequest $request): JsonResponse
    {
        $estadoStr = $request->input('estado', EstadoCicloPrueba::PLANIFICADO->value);
        
        $actividadesDTO = [];
        if ($request->has('actividades') && is_array($request->input('actividades'))) {
            foreach ($request->input('actividades') as $actData) {
                $actividadesDTO[] = new ActividadDTO(
                    $actData['orden'],
                    $actData['titulo'],
                    $actData['descripcion'] ?? null,
                    isset($actData['tipo']) ? TipoActividadCiclo::from($actData['tipo']) : null,
                    isset($actData['resultado']) ? ResultadoActividadCiclo::from($actData['resultado']) : null,
                    isset($actData['fecha_inicio']) ? new DateTime($actData['fecha_inicio']) : null,
                    isset($actData['fecha_fin']) ? new DateTime($actData['fecha_fin']) : null,
                    $actData['observaciones'] ?? null
                );
            }
        }

        $dto = new CrearCicloPruebaDTO(
            $request->input('proyecto_id'),
            $request->input('version_id'),
            $request->input('nombre'),
            $request->input('descripcion'),
            $request->input('tipo') ? TipoCicloPrueba::from($request->input('tipo')) : null,
            EstadoCicloPrueba::from($estadoStr),
            $request->input('fecha_inicio') ? new DateTime($request->input('fecha_inicio')) : null,
            $request->input('fecha_fin') ? new DateTime($request->input('fecha_fin')) : null,
            $request->input('objetivo'),
            $request->input('alcance'),
            $request->input('conclusion'),
            $request->input('observaciones'),
            $actividadesDTO
        );

        $cicloObj = $this->crearCicloPrueba->ejecutar($dto);

        return response()->json([
            'mensaje' => 'Ciclo de prueba creado correctamente.',
            'datos' => new CicloPruebaResource($cicloObj)
        ], 201);
    }

    #[OA\Get(
        path: '/api/ciclos-prueba/{ciclo}',
        operationId: 'obtenerCicloPrueba',
        description: 'Obtiene detalles de un ciclo y sus actividades',
        summary: 'Obtener Ciclo de Prueba',
        security: [['bearerAuth' => []]],
        tags: ['Ciclos de Prueba']
    )]
    #[OA\Parameter(name: 'ciclo', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Ciclo obtenido')]
    #[OA\Response(response: 404, description: 'No encontrado')]
    public function show(int $id): JsonResponse
    {
        try {
            $cicloObj = $this->obtenerCicloPrueba->ejecutar($id);
            return response()->json([
                'mensaje' => 'Ciclo de prueba obtenido correctamente.',
                'datos' => new CicloPruebaResource($cicloObj)
            ], 200);
        } catch (CicloPruebaNoEncontrado $e) {
            return response()->json(['mensaje' => $e->getMessage()], 404);
        }
    }

    #[OA\Put(
        path: '/api/ciclos-prueba/{ciclo}',
        operationId: 'actualizarCicloPrueba',
        description: 'Actualiza ciclo y reemplaza actividades',
        summary: 'Actualizar Ciclo de Prueba',
        security: [['bearerAuth' => []]],
        tags: ['Ciclos de Prueba']
    )]
    #[OA\Parameter(name: 'ciclo', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['proyecto_id', 'nombre'],
            properties: [
                new OA\Property(property: 'proyecto_id', type: 'integer'),
                new OA\Property(property: 'version_id', type: 'integer'),
                new OA\Property(property: 'nombre', type: 'string'),
                new OA\Property(property: 'descripcion', type: 'string'),
                new OA\Property(property: 'tipo', type: 'string'),
                new OA\Property(property: 'estado', type: 'string'),
                new OA\Property(property: 'fecha_inicio', type: 'string', format: 'date-time'),
                new OA\Property(property: 'fecha_fin', type: 'string', format: 'date-time'),
                new OA\Property(property: 'objetivo', type: 'string'),
                new OA\Property(property: 'alcance', type: 'string'),
                new OA\Property(property: 'conclusion', type: 'string'),
                new OA\Property(property: 'observaciones', type: 'string'),
                new OA\Property(property: 'actividades', type: 'array', items: new OA\Items(type: 'object'))
            ]
        )
    )]
    #[OA\Response(response: 200, description: 'Ciclo actualizado')]
    #[OA\Response(response: 404, description: 'No encontrado')]
    public function update(ActualizarCicloPruebaRequest $request, int $id): JsonResponse
    {
        try {
            $estadoStr = $request->input('estado', EstadoCicloPrueba::PLANIFICADO->value);
            
            $actividadesDTO = [];
            if ($request->has('actividades') && is_array($request->input('actividades'))) {
                foreach ($request->input('actividades') as $actData) {
                    $actividadesDTO[] = new ActividadDTO(
                        $actData['orden'],
                        $actData['titulo'],
                        $actData['descripcion'] ?? null,
                        isset($actData['tipo']) ? TipoActividadCiclo::from($actData['tipo']) : null,
                        isset($actData['resultado']) ? ResultadoActividadCiclo::from($actData['resultado']) : null,
                        isset($actData['fecha_inicio']) ? new DateTime($actData['fecha_inicio']) : null,
                        isset($actData['fecha_fin']) ? new DateTime($actData['fecha_fin']) : null,
                        $actData['observaciones'] ?? null
                    );
                }
            }

            $dto = new ActualizarCicloPruebaDTO(
                $id,
                $request->input('proyecto_id'),
                $request->input('version_id'),
                $request->input('nombre'),
                $request->input('descripcion'),
                $request->input('tipo') ? TipoCicloPrueba::from($request->input('tipo')) : null,
                EstadoCicloPrueba::from($estadoStr),
                $request->input('fecha_inicio') ? new DateTime($request->input('fecha_inicio')) : null,
                $request->input('fecha_fin') ? new DateTime($request->input('fecha_fin')) : null,
                $request->input('objetivo'),
                $request->input('alcance'),
                $request->input('conclusion'),
                $request->input('observaciones'),
                $actividadesDTO
            );

            $cicloObj = $this->actualizarCicloPrueba->ejecutar($dto);

            return response()->json([
                'mensaje' => 'Ciclo de prueba actualizado correctamente.',
                'datos' => new CicloPruebaResource($cicloObj)
            ], 200);
        } catch (CicloPruebaNoEncontrado $e) {
            return response()->json(['mensaje' => $e->getMessage()], 404);
        }
    }

    #[OA\Delete(
        path: '/api/ciclos-prueba/{ciclo}',
        operationId: 'eliminarCicloPrueba',
        description: 'Elimina un ciclo y sus actividades (CASCADE)',
        summary: 'Eliminar Ciclo de Prueba',
        security: [['bearerAuth' => []]],
        tags: ['Ciclos de Prueba']
    )]
    #[OA\Parameter(name: 'ciclo', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Ciclo eliminado')]
    #[OA\Response(response: 404, description: 'No encontrado')]
    public function destroy(int $id): JsonResponse
    {
        try {
            $this->eliminarCicloPrueba->ejecutar($id);
            return response()->json(['mensaje' => 'Ciclo de prueba eliminado correctamente.'], 200);
        } catch (CicloPruebaNoEncontrado $e) {
            return response()->json(['mensaje' => $e->getMessage()], 404);
        }
    }
}
