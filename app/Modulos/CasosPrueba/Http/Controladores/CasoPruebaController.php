<?php

namespace App\Modulos\CasosPrueba\Http\Controladores;

use App\Modulos\Core\Http\Controladores\Controller;
use App\Modulos\CasosPrueba\Aplicacion\CasosDeUso\ActualizarCasoPrueba;
use App\Modulos\CasosPrueba\Aplicacion\CasosDeUso\CrearCasoPrueba;
use App\Modulos\CasosPrueba\Aplicacion\CasosDeUso\EliminarCasoPrueba;
use App\Modulos\CasosPrueba\Aplicacion\CasosDeUso\ListarCasosPrueba;
use App\Modulos\CasosPrueba\Aplicacion\CasosDeUso\ObtenerCasoPrueba;
use App\Modulos\CasosPrueba\Aplicacion\DTO\ActualizarCasoPruebaDTO;
use App\Modulos\CasosPrueba\Aplicacion\DTO\CrearCasoPruebaDTO;
use App\Modulos\CasosPrueba\Aplicacion\DTO\PasoDTO;
use App\Modulos\CasosPrueba\Dominio\Enumeraciones\EstadoCasoPrueba;
use App\Modulos\CasosPrueba\Dominio\Enumeraciones\Prioridad;
use App\Modulos\CasosPrueba\Dominio\Enumeraciones\TipoCasoPrueba;
use App\Modulos\CasosPrueba\Dominio\Excepciones\CodigoCasoPruebaDuplicado;
use App\Modulos\CasosPrueba\Dominio\Excepciones\CasoPruebaNoEncontrado;
use App\Modulos\CasosPrueba\Http\Requests\ActualizarCasoPruebaRequest;
use App\Modulos\CasosPrueba\Http\Requests\CrearCasoPruebaRequest;
use App\Modulos\CasosPrueba\Http\Resources\CasoPruebaResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class CasoPruebaController extends Controller
{
    private ListarCasosPrueba $listarCasosPrueba;
    private ObtenerCasoPrueba $obtenerCasoPrueba;
    private CrearCasoPrueba $crearCasoPrueba;
    private ActualizarCasoPrueba $actualizarCasoPrueba;
    private EliminarCasoPrueba $eliminarCasoPrueba;

    public function __construct(
        ListarCasosPrueba $listarCasosPrueba,
        ObtenerCasoPrueba $obtenerCasoPrueba,
        CrearCasoPrueba $crearCasoPrueba,
        ActualizarCasoPrueba $actualizarCasoPrueba,
        EliminarCasoPrueba $eliminarCasoPrueba
    ) {
        $this->listarCasosPrueba = $listarCasosPrueba;
        $this->obtenerCasoPrueba = $obtenerCasoPrueba;
        $this->crearCasoPrueba = $crearCasoPrueba;
        $this->actualizarCasoPrueba = $actualizarCasoPrueba;
        $this->eliminarCasoPrueba = $eliminarCasoPrueba;
    }

    #[OA\Get(
        path: '/api/casos-prueba',
        operationId: 'listarCasosPrueba',
        description: 'Obtiene la lista de casos de prueba, opcionalmente filtrados por proyecto o requerimiento',
        summary: 'Listar Casos de Prueba',
        security: [['bearerAuth' => []]],
        tags: ['Casos de Prueba']
    )]
    #[OA\Parameter(
        name: 'proyecto_id',
        description: 'ID del proyecto para filtrar',
        in: 'query',
        required: false,
        schema: new OA\Schema(type: 'integer')
    )]
    #[OA\Parameter(
        name: 'requerimiento_id',
        description: 'ID del requerimiento para filtrar',
        in: 'query',
        required: false,
        schema: new OA\Schema(type: 'integer')
    )]
    #[OA\Response(
        response: 200,
        description: 'Lista obtenida correctamente',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'mensaje', type: 'string', example: 'Casos de prueba obtenidos correctamente.'),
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
        $requerimientoId = $request->query('requerimiento_id') ? (int) $request->query('requerimiento_id') : null;
        
        $casos = $this->listarCasosPrueba->ejecutar($proyectoId, $requerimientoId);

        return response()->json([
            'mensaje' => 'Casos de prueba obtenidos correctamente.',
            'datos' => CasoPruebaResource::collection($casos)
        ], 200);
    }

    #[OA\Post(
        path: '/api/casos-prueba',
        operationId: 'crearCasoPrueba',
        description: 'Registra un nuevo caso de prueba y sus pasos asociados de forma transaccional',
        summary: 'Crear Caso de Prueba',
        security: [['bearerAuth' => []]],
        tags: ['Casos de Prueba']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['proyecto_id', 'codigo', 'titulo'],
            properties: [
                new OA\Property(property: 'proyecto_id', type: 'integer', example: 1),
                new OA\Property(property: 'requerimiento_id', type: 'integer', example: 1),
                new OA\Property(property: 'codigo', type: 'string', example: 'CP-LOGIN-01'),
                new OA\Property(property: 'titulo', type: 'string', example: 'Login exitoso'),
                new OA\Property(property: 'descripcion', type: 'string'),
                new OA\Property(property: 'precondiciones', type: 'string'),
                new OA\Property(property: 'resultado_esperado', type: 'string'),
                new OA\Property(property: 'prioridad', type: 'string', example: 'alta'),
                new OA\Property(property: 'tipo', type: 'string', example: 'funcional'),
                new OA\Property(property: 'estado', type: 'string', example: 'borrador'),
                new OA\Property(
                    property: 'pasos',
                    type: 'array',
                    items: new OA\Items(
                        properties: [
                            new OA\Property(property: 'orden', type: 'integer', example: 1),
                            new OA\Property(property: 'descripcion', type: 'string', example: 'Ingresar credenciales validas'),
                            new OA\Property(property: 'resultado_esperado', type: 'string', example: 'Se habilita botón login')
                        ]
                    )
                )
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Caso de prueba creado correctamente')]
    #[OA\Response(response: 409, description: 'Código duplicado')]
    #[OA\Response(response: 422, description: 'Error de validación')]
    public function store(CrearCasoPruebaRequest $request): JsonResponse
    {
        try {
            $estadoStr = $request->input('estado', EstadoCasoPrueba::BORRADOR->value);
            
            $pasosDTO = [];
            if ($request->has('pasos') && is_array($request->input('pasos'))) {
                foreach ($request->input('pasos') as $pasoData) {
                    $pasosDTO[] = new PasoDTO(
                        $pasoData['orden'],
                        $pasoData['descripcion'],
                        $pasoData['resultado_esperado'] ?? null
                    );
                }
            }

            $dto = new CrearCasoPruebaDTO(
                $request->input('proyecto_id'),
                $request->input('requerimiento_id'),
                $request->input('codigo'),
                $request->input('titulo'),
                $request->input('descripcion'),
                $request->input('precondiciones'),
                $request->input('resultado_esperado'),
                $request->input('prioridad') ? Prioridad::from($request->input('prioridad')) : null,
                $request->input('tipo') ? TipoCasoPrueba::from($request->input('tipo')) : null,
                EstadoCasoPrueba::from($estadoStr),
                $pasosDTO
            );

            $casoObj = $this->crearCasoPrueba->ejecutar($dto);

            return response()->json([
                'mensaje' => 'Caso de prueba creado correctamente.',
                'datos' => new CasoPruebaResource($casoObj)
            ], 201);
        } catch (CodigoCasoPruebaDuplicado $e) {
            return response()->json([
                'mensaje' => $e->getMessage()
            ], 409);
        }
    }

    #[OA\Get(
        path: '/api/casos-prueba/{caso}',
        operationId: 'obtenerCasoPrueba',
        description: 'Obtiene los detalles de un caso de prueba y sus pasos',
        summary: 'Obtener Caso de Prueba',
        security: [['bearerAuth' => []]],
        tags: ['Casos de Prueba']
    )]
    #[OA\Parameter(
        name: 'caso',
        description: 'ID del caso de prueba',
        in: 'path',
        required: true,
        schema: new OA\Schema(type: 'integer')
    )]
    #[OA\Response(response: 200, description: 'Caso obtenido correctamente')]
    #[OA\Response(response: 404, description: 'Caso no encontrado')]
    public function show(int $id): JsonResponse
    {
        try {
            $casoObj = $this->obtenerCasoPrueba->ejecutar($id);

            return response()->json([
                'mensaje' => 'Caso de prueba obtenido correctamente.',
                'datos' => new CasoPruebaResource($casoObj)
            ], 200);
        } catch (CasoPruebaNoEncontrado $e) {
            return response()->json([
                'mensaje' => $e->getMessage()
            ], 404);
        }
    }

    #[OA\Put(
        path: '/api/casos-prueba/{caso}',
        operationId: 'actualizarCasoPrueba',
        description: 'Actualiza los datos del caso de prueba y reemplaza sus pasos por los enviados',
        summary: 'Actualizar Caso de Prueba',
        security: [['bearerAuth' => []]],
        tags: ['Casos de Prueba']
    )]
    #[OA\Parameter(
        name: 'caso',
        description: 'ID del caso de prueba',
        in: 'path',
        required: true,
        schema: new OA\Schema(type: 'integer')
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['proyecto_id', 'codigo', 'titulo'],
            properties: [
                new OA\Property(property: 'proyecto_id', type: 'integer'),
                new OA\Property(property: 'requerimiento_id', type: 'integer'),
                new OA\Property(property: 'codigo', type: 'string'),
                new OA\Property(property: 'titulo', type: 'string'),
                new OA\Property(property: 'descripcion', type: 'string'),
                new OA\Property(property: 'precondiciones', type: 'string'),
                new OA\Property(property: 'resultado_esperado', type: 'string'),
                new OA\Property(property: 'prioridad', type: 'string'),
                new OA\Property(property: 'tipo', type: 'string'),
                new OA\Property(property: 'estado', type: 'string'),
                new OA\Property(property: 'pasos', type: 'array', items: new OA\Items(type: 'object'))
            ]
        )
    )]
    #[OA\Response(response: 200, description: 'Caso actualizado correctamente')]
    #[OA\Response(response: 404, description: 'Caso no encontrado')]
    #[OA\Response(response: 409, description: 'Código duplicado')]
    #[OA\Response(response: 422, description: 'Error de validación')]
    public function update(ActualizarCasoPruebaRequest $request, int $id): JsonResponse
    {
        try {
            $estadoStr = $request->input('estado', EstadoCasoPrueba::BORRADOR->value);
            
            $pasosDTO = [];
            if ($request->has('pasos') && is_array($request->input('pasos'))) {
                foreach ($request->input('pasos') as $pasoData) {
                    $pasosDTO[] = new PasoDTO(
                        $pasoData['orden'],
                        $pasoData['descripcion'],
                        $pasoData['resultado_esperado'] ?? null
                    );
                }
            }

            $dto = new ActualizarCasoPruebaDTO(
                $id,
                $request->input('proyecto_id'),
                $request->input('requerimiento_id'),
                $request->input('codigo'),
                $request->input('titulo'),
                $request->input('descripcion'),
                $request->input('precondiciones'),
                $request->input('resultado_esperado'),
                $request->input('prioridad') ? Prioridad::from($request->input('prioridad')) : null,
                $request->input('tipo') ? TipoCasoPrueba::from($request->input('tipo')) : null,
                EstadoCasoPrueba::from($estadoStr),
                $pasosDTO
            );

            $casoObj = $this->actualizarCasoPrueba->ejecutar($dto);

            return response()->json([
                'mensaje' => 'Caso de prueba actualizado correctamente.',
                'datos' => new CasoPruebaResource($casoObj)
            ], 200);
        } catch (CasoPruebaNoEncontrado $e) {
            return response()->json([
                'mensaje' => $e->getMessage()
            ], 404);
        } catch (CodigoCasoPruebaDuplicado $e) {
            return response()->json([
                'mensaje' => $e->getMessage()
            ], 409);
        }
    }

    #[OA\Delete(
        path: '/api/casos-prueba/{caso}',
        operationId: 'eliminarCasoPrueba',
        description: 'Elimina permanentemente un caso de prueba y sus pasos (CASCADE en DB)',
        summary: 'Eliminar Caso de Prueba',
        security: [['bearerAuth' => []]],
        tags: ['Casos de Prueba']
    )]
    #[OA\Parameter(
        name: 'caso',
        description: 'ID del caso de prueba',
        in: 'path',
        required: true,
        schema: new OA\Schema(type: 'integer')
    )]
    #[OA\Response(response: 200, description: 'Caso eliminado correctamente')]
    #[OA\Response(response: 404, description: 'Caso no encontrado')]
    public function destroy(int $id): JsonResponse
    {
        try {
            $this->eliminarCasoPrueba->ejecutar($id);

            return response()->json([
                'mensaje' => 'Caso de prueba eliminado correctamente.'
            ], 200);
        } catch (CasoPruebaNoEncontrado $e) {
            return response()->json([
                'mensaje' => $e->getMessage()
            ], 404);
        }
    }
}
