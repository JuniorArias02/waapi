<?php

namespace App\Modulos\Empresas\Http\Controladores;

use App\Modulos\Core\Http\Controladores\Controller;
use App\Modulos\Empresas\Aplicacion\CasosDeUso\ActualizarEmpresa;
use App\Modulos\Empresas\Aplicacion\CasosDeUso\CrearEmpresa;
use App\Modulos\Empresas\Aplicacion\CasosDeUso\EliminarEmpresa;
use App\Modulos\Empresas\Aplicacion\CasosDeUso\ListarEmpresas;
use App\Modulos\Empresas\Aplicacion\CasosDeUso\ObtenerEmpresa;
use App\Modulos\Empresas\Aplicacion\DTO\ActualizarEmpresaDTO;
use App\Modulos\Empresas\Aplicacion\DTO\CrearEmpresaDTO;
use App\Modulos\Empresas\Dominio\Excepciones\EmpresaNoEncontrada;
use App\Modulos\Empresas\Http\Requests\ActualizarEmpresaRequest;
use App\Modulos\Empresas\Http\Requests\CrearEmpresaRequest;
use App\Modulos\Empresas\Http\Resources\EmpresaResource;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class EmpresaController extends Controller
{
    private ListarEmpresas $listarEmpresas;
    private ObtenerEmpresa $obtenerEmpresa;
    private CrearEmpresa $crearEmpresa;
    private ActualizarEmpresa $actualizarEmpresa;
    private EliminarEmpresa $eliminarEmpresa;

    public function __construct(
        ListarEmpresas $listarEmpresas,
        ObtenerEmpresa $obtenerEmpresa,
        CrearEmpresa $crearEmpresa,
        ActualizarEmpresa $actualizarEmpresa,
        EliminarEmpresa $eliminarEmpresa
    ) {
        $this->listarEmpresas = $listarEmpresas;
        $this->obtenerEmpresa = $obtenerEmpresa;
        $this->crearEmpresa = $crearEmpresa;
        $this->actualizarEmpresa = $actualizarEmpresa;
        $this->eliminarEmpresa = $eliminarEmpresa;
    }

    #[OA\Get(
        path: '/api/empresas',
        operationId: 'listarEmpresas',
        description: 'Obtiene la lista de todas las empresas registradas',
        summary: 'Listar empresas',
        security: [['bearerAuth' => []]],
        tags: ['Empresas']
    )]
    #[OA\Response(
        response: 200,
        description: 'Lista obtenida correctamente',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'mensaje', type: 'string', example: 'Empresas obtenidas correctamente.'),
                new OA\Property(
                    property: 'datos',
                    type: 'array',
                    items: new OA\Items(
                        properties: [
                            new OA\Property(property: 'id', type: 'integer'),
                            new OA\Property(property: 'nombre', type: 'string')
                        ]
                    )
                )
            ]
        )
    )]
    public function index(): JsonResponse
    {
        $empresas = $this->listarEmpresas->ejecutar();

        return response()->json([
            'mensaje' => 'Empresas obtenidas correctamente.',
            'datos' => EmpresaResource::collection($empresas)
        ], 200);
    }

    #[OA\Post(
        path: '/api/empresas',
        operationId: 'crearEmpresa',
        description: 'Registra una nueva empresa en el sistema',
        summary: 'Crear empresa',
        security: [['bearerAuth' => []]],
        tags: ['Empresas']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['nombre'],
            properties: [
                new OA\Property(property: 'nombre', type: 'string', example: 'Mi Empresa SAS'),
                new OA\Property(property: 'identificacion', type: 'string', example: 'NIT 900.123.456-7'),
                new OA\Property(property: 'contacto', type: 'string', example: 'Juan Pérez'),
                new OA\Property(property: 'email', type: 'string', format: 'email', example: 'contacto@empresa.com'),
                new OA\Property(property: 'telefono', type: 'string', example: '+57 300 123 4567'),
                new OA\Property(property: 'observaciones', type: 'string', example: 'Cliente principal'),
                new OA\Property(property: 'activo', type: 'boolean', example: true)
            ]
        )
    )]
    #[OA\Response(
        response: 201,
        description: 'Empresa creada correctamente'
    )]
    #[OA\Response(response: 422, description: 'Error de validación')]
    public function store(CrearEmpresaRequest $request): JsonResponse
    {
        $dto = new CrearEmpresaDTO(
            $request->input('nombre'),
            $request->input('identificacion'),
            $request->input('contacto'),
            $request->input('email'),
            $request->input('telefono'),
            $request->input('observaciones'),
            $request->input('activo', true)
        );

        $empresa = $this->crearEmpresa->ejecutar($dto);

        return response()->json([
            'mensaje' => 'Empresa creada correctamente.',
            'datos' => new EmpresaResource($empresa)
        ], 201);
    }

    #[OA\Get(
        path: '/api/empresas/{empresa}',
        operationId: 'obtenerEmpresa',
        description: 'Obtiene los detalles de una empresa específica por su ID',
        summary: 'Obtener empresa',
        security: [['bearerAuth' => []]],
        tags: ['Empresas']
    )]
    #[OA\Parameter(
        name: 'empresa',
        description: 'ID de la empresa',
        in: 'path',
        required: true,
        schema: new OA\Schema(type: 'integer')
    )]
    #[OA\Response(
        response: 200,
        description: 'Empresa obtenida correctamente'
    )]
    #[OA\Response(response: 404, description: 'Empresa no encontrada')]
    public function show(int $id): JsonResponse
    {
        try {
            $empresa = $this->obtenerEmpresa->ejecutar($id);

            return response()->json([
                'mensaje' => 'Empresa obtenida correctamente.',
                'datos' => new EmpresaResource($empresa)
            ], 200);
        } catch (EmpresaNoEncontrada $e) {
            return response()->json([
                'mensaje' => $e->getMessage()
            ], 404);
        }
    }

    #[OA\Put(
        path: '/api/empresas/{empresa}',
        operationId: 'actualizarEmpresa',
        description: 'Actualiza los datos de una empresa existente',
        summary: 'Actualizar empresa',
        security: [['bearerAuth' => []]],
        tags: ['Empresas']
    )]
    #[OA\Parameter(
        name: 'empresa',
        description: 'ID de la empresa',
        in: 'path',
        required: true,
        schema: new OA\Schema(type: 'integer')
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['nombre'],
            properties: [
                new OA\Property(property: 'nombre', type: 'string', example: 'Mi Empresa SAS Editada'),
                new OA\Property(property: 'identificacion', type: 'string'),
                new OA\Property(property: 'contacto', type: 'string'),
                new OA\Property(property: 'email', type: 'string', format: 'email'),
                new OA\Property(property: 'telefono', type: 'string'),
                new OA\Property(property: 'observaciones', type: 'string'),
                new OA\Property(property: 'activo', type: 'boolean')
            ]
        )
    )]
    #[OA\Response(
        response: 200,
        description: 'Empresa actualizada correctamente'
    )]
    #[OA\Response(response: 404, description: 'Empresa no encontrada')]
    #[OA\Response(response: 422, description: 'Error de validación')]
    public function update(ActualizarEmpresaRequest $request, int $id): JsonResponse
    {
        try {
            $dto = new ActualizarEmpresaDTO(
                $id,
                $request->input('nombre'),
                $request->input('identificacion'),
                $request->input('contacto'),
                $request->input('email'),
                $request->input('telefono'),
                $request->input('observaciones'),
                $request->input('activo', true)
            );

            $empresa = $this->actualizarEmpresa->ejecutar($dto);

            return response()->json([
                'mensaje' => 'Empresa actualizada correctamente.',
                'datos' => new EmpresaResource($empresa)
            ], 200);
        } catch (EmpresaNoEncontrada $e) {
            return response()->json([
                'mensaje' => $e->getMessage()
            ], 404);
        }
    }

    #[OA\Delete(
        path: '/api/empresas/{empresa}',
        operationId: 'eliminarEmpresa',
        description: 'Elimina permanentemente una empresa del sistema',
        summary: 'Eliminar empresa',
        security: [['bearerAuth' => []]],
        tags: ['Empresas']
    )]
    #[OA\Parameter(
        name: 'empresa',
        description: 'ID de la empresa',
        in: 'path',
        required: true,
        schema: new OA\Schema(type: 'integer')
    )]
    #[OA\Response(
        response: 200,
        description: 'Empresa eliminada correctamente'
    )]
    #[OA\Response(response: 404, description: 'Empresa no encontrada')]
    public function destroy(int $id): JsonResponse
    {
        try {
            $this->eliminarEmpresa->ejecutar($id);

            return response()->json([
                'mensaje' => 'Empresa eliminada correctamente.'
            ], 200);
        } catch (EmpresaNoEncontrada $e) {
            return response()->json([
                'mensaje' => $e->getMessage()
            ], 404);
        }
    }
}
