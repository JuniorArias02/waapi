<?php

namespace App\Modulos\Proyectos\Http\Controladores;

use App\Modulos\Core\Http\Controladores\Controller;
use App\Modulos\Proyectos\Aplicacion\CasosDeUso\ActualizarProyecto;
use App\Modulos\Proyectos\Aplicacion\CasosDeUso\CrearProyecto;
use App\Modulos\Proyectos\Aplicacion\CasosDeUso\EliminarProyecto;
use App\Modulos\Proyectos\Aplicacion\CasosDeUso\ListarProyectos;
use App\Modulos\Proyectos\Aplicacion\CasosDeUso\ObtenerProyecto;
use App\Modulos\Proyectos\Aplicacion\DTO\ActualizarProyectoDTO;
use App\Modulos\Proyectos\Aplicacion\DTO\CrearProyectoDTO;
use App\Modulos\Proyectos\Aplicacion\DTO\ProyectoListadoDTO;
use App\Modulos\Proyectos\Dominio\Enumeraciones\EstadoProyecto;
use App\Modulos\Proyectos\Dominio\Excepciones\CodigoProyectoDuplicado;
use App\Modulos\Proyectos\Dominio\Excepciones\ProyectoNoEncontrado;
use App\Modulos\Proyectos\Http\Requests\ActualizarProyectoRequest;
use App\Modulos\Proyectos\Http\Requests\CrearProyectoRequest;
use App\Modulos\Proyectos\Http\Resources\ProyectoResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use DateTime;
use OpenApi\Attributes as OA;

class ProyectoController extends Controller
{
    private ListarProyectos $listarProyectos;
    private ObtenerProyecto $obtenerProyecto;
    private CrearProyecto $crearProyecto;
    private ActualizarProyecto $actualizarProyecto;
    private EliminarProyecto $eliminarProyecto;

    public function __construct(
        ListarProyectos $listarProyectos,
        ObtenerProyecto $obtenerProyecto,
        CrearProyecto $crearProyecto,
        ActualizarProyecto $actualizarProyecto,
        EliminarProyecto $eliminarProyecto
    ) {
        $this->listarProyectos = $listarProyectos;
        $this->obtenerProyecto = $obtenerProyecto;
        $this->crearProyecto = $crearProyecto;
        $this->actualizarProyecto = $actualizarProyecto;
        $this->eliminarProyecto = $eliminarProyecto;
    }

    #[OA\Get(
        path: '/api/proyectos',
        operationId: 'listarProyectos',
        description: 'Obtiene la lista de todos los proyectos filtrada por estado o nombre de la empresa',
        summary: 'Listar proyectos',
        security: [['bearerAuth' => []]],
        tags: ['Proyectos']
    )]
    #[OA\Parameter(
        name: 'estado',
        description: 'Estado del proyecto para filtrar (activo, pausado, finalizado, cancelado)',
        in: 'query',
        required: false,
        schema: new OA\Schema(type: 'string')
    )]
    #[OA\Parameter(
        name: 'nombre_empresa',
        description: 'Nombre de la empresa para filtrar/buscar',
        in: 'query',
        required: false,
        schema: new OA\Schema(type: 'string')
    )]
    #[OA\Parameter(
        name: 'buscar',
        description: 'Nombre del proyecto para buscar',
        in: 'query',
        required: false,
        schema: new OA\Schema(type: 'string')
    )]
    #[OA\Response(
        response: 200,
        description: 'Lista obtenida correctamente',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'mensaje', type: 'string', example: 'Proyectos obtenidos correctamente.'),
                new OA\Property(
                    property: 'datos',
                    type: 'array',
                    items: new OA\Items(
                        properties: [
                            new OA\Property(property: 'id', type: 'integer'),
                            new OA\Property(property: 'nombre', type: 'string'),
                            new OA\Property(property: 'estado', type: 'string'),
                            new OA\Property(property: 'empresaNombre', type: 'string'),
                            new OA\Property(property: 'empresaObservacion', type: 'string', nullable: true)
                        ]
                    )
                )
            ]
        )
    )]
    public function index(Request $request): JsonResponse
    {
        // 1. Recibir los filtros de la URL
        $filtros = [
            'empresa_id'     => $request->query('empresa_id') ? (int) $request->query('empresa_id') : null,
            'nombre'         => $request->query('buscar'),
            'estado'         => $request->query('estado'),
            'nombre_empresa' => $request->query('nombre_empresa') ?? $request->query('empresa')
        ];

        // 2. Obtener proyectos
        $proyectos = $this->listarProyectos->ejecutar($filtros);

        // 3. Mapear al DTO
        $datos = array_map(function ($proyecto) {
            $empresa = $proyecto->getEmpresa();
            
            return new ProyectoListadoDTO(
                id: $proyecto->getId(),
                nombre: $proyecto->getNombre(),
                estado: strtoupper($proyecto->getEstado()->value),
                empresaNombre: $empresa ? $empresa->getNombre() : 'Sin Empresa',
                empresaObservacion: $empresa ? $empresa->getObservaciones() : null
            );
        }, $proyectos);

        return response()->json([
            'mensaje' => 'Proyectos obtenidos correctamente.',
            'datos' => $datos
        ], 200);
    }

    #[OA\Post(
        path: '/api/proyectos',
        operationId: 'crearProyecto',
        description: 'Registra un nuevo proyecto en el sistema asociado a una empresa',
        summary: 'Crear proyecto',
        security: [['bearerAuth' => []]],
        tags: ['Proyectos']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['empresa_id', 'nombre', 'codigo'],
            properties: [
                new OA\Property(property: 'empresa_id', type: 'integer', example: 1),
                new OA\Property(property: 'nombre', type: 'string', example: 'Sistema de Ventas POS'),
                new OA\Property(property: 'codigo', type: 'string', example: 'PRJ-VENTAS-01'),
                new OA\Property(property: 'descripcion', type: 'string', example: 'Proyecto de modernización del POS'),
                new OA\Property(property: 'tipo', type: 'string', example: 'web'),
                new OA\Property(property: 'estado', type: 'string', example: 'activo'),
                new OA\Property(property: 'fecha_inicio', type: 'string', format: 'date', example: '2026-09-01'),
                new OA\Property(property: 'fecha_fin', type: 'string', format: 'date', example: '2027-03-01'),
                new OA\Property(property: 'observaciones', type: 'string', example: 'Fase inicial')
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Proyecto creado correctamente')]
    #[OA\Response(response: 409, description: 'Código de proyecto duplicado')]
    #[OA\Response(response: 422, description: 'Error de validación')]
    public function store(CrearProyectoRequest $request): JsonResponse
    {
        try {
            $estadoStr = $request->input('estado', EstadoProyecto::ACTIVO->value);
            
            $dto = new CrearProyectoDTO(
                $request->input('empresa_id'),
                $request->input('nombre'),
                $request->input('codigo'),
                $request->input('descripcion'),
                $request->input('tipo'),
                EstadoProyecto::from($estadoStr),
                $request->input('fecha_inicio') ? new DateTime($request->input('fecha_inicio')) : null,
                $request->input('fecha_fin') ? new DateTime($request->input('fecha_fin')) : null,
                $request->input('observaciones')
            );

            $proyecto = $this->crearProyecto->ejecutar($dto);

            return response()->json([
                'mensaje' => 'Proyecto creado correctamente.',
                'datos' => new ProyectoResource($proyecto)
            ], 201);
        } catch (CodigoProyectoDuplicado $e) {
            return response()->json([
                'mensaje' => $e->getMessage()
            ], 409);
        }
    }

    #[OA\Get(
        path: '/api/proyectos/{proyecto}',
        operationId: 'obtenerProyecto',
        description: 'Obtiene los detalles de un proyecto específico por su ID',
        summary: 'Obtener proyecto',
        security: [['bearerAuth' => []]],
        tags: ['Proyectos']
    )]
    #[OA\Parameter(
        name: 'proyecto',
        description: 'ID del proyecto',
        in: 'path',
        required: true,
        schema: new OA\Schema(type: 'integer')
    )]
    #[OA\Response(response: 200, description: 'Proyecto obtenido correctamente')]
    #[OA\Response(response: 404, description: 'Proyecto no encontrado')]
    public function show(int $id): JsonResponse
    {
        try {
            $proyecto = $this->obtenerProyecto->ejecutar($id);

            return response()->json([
                'mensaje' => 'Proyecto obtenido correctamente.',
                'datos' => new ProyectoResource($proyecto)
            ], 200);
        } catch (ProyectoNoEncontrado $e) {
            return response()->json([
                'mensaje' => $e->getMessage()
            ], 404);
        }
    }

    #[OA\Put(
        path: '/api/proyectos/{proyecto}',
        operationId: 'actualizarProyecto',
        description: 'Actualiza los datos de un proyecto existente',
        summary: 'Actualizar proyecto',
        security: [['bearerAuth' => []]],
        tags: ['Proyectos']
    )]
    #[OA\Parameter(
        name: 'proyecto',
        description: 'ID del proyecto',
        in: 'path',
        required: true,
        schema: new OA\Schema(type: 'integer')
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['empresa_id', 'nombre', 'codigo'],
            properties: [
                new OA\Property(property: 'empresa_id', type: 'integer'),
                new OA\Property(property: 'nombre', type: 'string'),
                new OA\Property(property: 'codigo', type: 'string'),
                new OA\Property(property: 'descripcion', type: 'string'),
                new OA\Property(property: 'tipo', type: 'string'),
                new OA\Property(property: 'estado', type: 'string'),
                new OA\Property(property: 'fecha_inicio', type: 'string', format: 'date'),
                new OA\Property(property: 'fecha_fin', type: 'string', format: 'date'),
                new OA\Property(property: 'observaciones', type: 'string')
            ]
        )
    )]
    #[OA\Response(response: 200, description: 'Proyecto actualizado correctamente')]
    #[OA\Response(response: 404, description: 'Proyecto no encontrado')]
    #[OA\Response(response: 409, description: 'Código de proyecto duplicado')]
    #[OA\Response(response: 422, description: 'Error de validación')]
    public function update(ActualizarProyectoRequest $request, int $id): JsonResponse
    {
        try {
            $estadoStr = $request->input('estado', EstadoProyecto::ACTIVO->value);
            
            $dto = new ActualizarProyectoDTO(
                $id,
                $request->input('empresa_id'),
                $request->input('nombre'),
                $request->input('codigo'),
                $request->input('descripcion'),
                $request->input('tipo'),
                EstadoProyecto::from($estadoStr),
                $request->input('fecha_inicio') ? new DateTime($request->input('fecha_inicio')) : null,
                $request->input('fecha_fin') ? new DateTime($request->input('fecha_fin')) : null,
                $request->input('observaciones')
            );

            $proyecto = $this->actualizarProyecto->ejecutar($dto);

            return response()->json([
                'mensaje' => 'Proyecto actualizado correctamente.',
                'datos' => new ProyectoResource($proyecto)
            ], 200);
        } catch (ProyectoNoEncontrado $e) {
            return response()->json([
                'mensaje' => $e->getMessage()
            ], 404);
        } catch (CodigoProyectoDuplicado $e) {
            return response()->json([
                'mensaje' => $e->getMessage()
            ], 409);
        }
    }

    #[OA\Delete(
        path: '/api/proyectos/{proyecto}',
        operationId: 'eliminarProyecto',
        description: 'Elimina permanentemente un proyecto del sistema',
        summary: 'Eliminar proyecto',
        security: [['bearerAuth' => []]],
        tags: ['Proyectos']
    )]
    #[OA\Parameter(
        name: 'proyecto',
        description: 'ID del proyecto',
        in: 'path',
        required: true,
        schema: new OA\Schema(type: 'integer')
    )]
    #[OA\Response(response: 200, description: 'Proyecto eliminado correctamente')]
    #[OA\Response(response: 404, description: 'Proyecto no encontrado')]
    public function destroy(int $id): JsonResponse
    {
        try {
            $this->eliminarProyecto->ejecutar($id);

            return response()->json([
                'mensaje' => 'Proyecto eliminado correctamente.'
            ], 200);
        } catch (ProyectoNoEncontrado $e) {
            return response()->json([
                'mensaje' => $e->getMessage()
            ], 404);
        }
    }
}
