<?php

namespace App\Modulos\Evidencias\Http\Controladores;

use App\Modulos\Core\Http\Controladores\Controller;
use App\Modulos\Evidencias\Aplicacion\CasosDeUso\EliminarEvidencia;
use App\Modulos\Evidencias\Aplicacion\CasosDeUso\ListarEvidencias;
use App\Modulos\Evidencias\Aplicacion\CasosDeUso\ObtenerEvidencia;
use App\Modulos\Evidencias\Aplicacion\CasosDeUso\SubirEvidencia;
use App\Modulos\Evidencias\Aplicacion\DTO\SubirEvidenciaDTO;
use App\Modulos\Evidencias\Dominio\Excepciones\EvidenciaNoEncontrada;
use App\Modulos\Evidencias\Http\Requests\SubirEvidenciaRequest;
use App\Modulos\Evidencias\Http\Resources\EvidenciaResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class EvidenciaController extends Controller
{
    private ListarEvidencias $listarEvidencias;
    private ObtenerEvidencia $obtenerEvidencia;
    private SubirEvidencia $subirEvidencia;
    private EliminarEvidencia $eliminarEvidencia;

    public function __construct(
        ListarEvidencias $listarEvidencias,
        ObtenerEvidencia $obtenerEvidencia,
        SubirEvidencia $subirEvidencia,
        EliminarEvidencia $eliminarEvidencia
    ) {
        $this->listarEvidencias = $listarEvidencias;
        $this->obtenerEvidencia = $obtenerEvidencia;
        $this->subirEvidencia = $subirEvidencia;
        $this->eliminarEvidencia = $eliminarEvidencia;
    }

    #[OA\Get(
        path: '/api/evidencias',
        operationId: 'listarEvidencias',
        description: 'Lista todas las evidencias. Permite filtrar por proyecto, incidencia, ejecución o actividad.',
        summary: 'Listar Evidencias',
        security: [['bearerAuth' => []]],
        tags: ['Evidencias']
    )]
    #[OA\Parameter(name: 'proyecto_id', in: 'query', required: false, schema: new OA\Schema(type: 'integer'))]
    #[OA\Parameter(name: 'incidencia_id', in: 'query', required: false, schema: new OA\Schema(type: 'integer'))]
    #[OA\Parameter(name: 'ejecucion_id', in: 'query', required: false, schema: new OA\Schema(type: 'integer'))]
    #[OA\Parameter(name: 'actividad_ciclo_id', in: 'query', required: false, schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Lista obtenida correctamente')]
    public function index(Request $request): JsonResponse
    {
        $proyectoId = $request->query('proyecto_id') ? (int) $request->query('proyecto_id') : null;
        $incidenciaId = $request->query('incidencia_id') ? (int) $request->query('incidencia_id') : null;
        $ejecucionId = $request->query('ejecucion_id') ? (int) $request->query('ejecucion_id') : null;
        $actividadCicloId = $request->query('actividad_ciclo_id') ? (int) $request->query('actividad_ciclo_id') : null;
        
        $evidencias = $this->listarEvidencias->ejecutar(
            $proyectoId,
            $incidenciaId,
            $ejecucionId,
            $actividadCicloId
        );

        return response()->json([
            'mensaje' => 'Evidencias obtenidas correctamente.',
            'datos' => EvidenciaResource::collection($evidencias)
        ], 200);
    }

    #[OA\Post(
        path: '/api/evidencias',
        operationId: 'subirEvidencia',
        description: 'Sube un archivo como evidencia. Usa multipart/form-data. Máx 50MB.',
        summary: 'Subir Evidencia',
        security: [['bearerAuth' => []]],
        tags: ['Evidencias']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\MediaType(
            mediaType: 'multipart/form-data',
            schema: new OA\Schema(
                required: ['proyecto_id', 'archivo'],
                properties: [
                    new OA\Property(property: 'proyecto_id', type: 'integer', example: 1),
                    new OA\Property(property: 'incidencia_id', type: 'integer'),
                    new OA\Property(property: 'ejecucion_id', type: 'integer'),
                    new OA\Property(property: 'actividad_ciclo_id', type: 'integer'),
                    new OA\Property(property: 'descripcion', type: 'string'),
                    new OA\Property(property: 'archivo', type: 'string', format: 'binary', description: 'El archivo a subir')
                ]
            )
        )
    )]
    #[OA\Response(response: 201, description: 'Evidencia subida correctamente')]
    #[OA\Response(response: 422, description: 'Error validación')]
    public function store(SubirEvidenciaRequest $request): JsonResponse
    {
        $dto = new SubirEvidenciaDTO(
            $request->input('proyecto_id'),
            $request->input('incidencia_id'),
            $request->input('ejecucion_id'),
            $request->input('actividad_ciclo_id'),
            $request->input('descripcion'),
            $request->file('archivo')
        );

        $evidencia = $this->subirEvidencia->ejecutar($dto);

        return response()->json([
            'mensaje' => 'Evidencia subida correctamente.',
            'datos' => new EvidenciaResource($evidencia)
        ], 201);
    }

    #[OA\Get(
        path: '/api/evidencias/{evidencia}',
        operationId: 'obtenerEvidencia',
        description: 'Obtiene detalles de una evidencia',
        summary: 'Obtener Evidencia',
        security: [['bearerAuth' => []]],
        tags: ['Evidencias']
    )]
    #[OA\Parameter(name: 'evidencia', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Evidencia obtenida')]
    #[OA\Response(response: 404, description: 'No encontrada')]
    public function show(int $id): JsonResponse
    {
        try {
            $evidencia = $this->obtenerEvidencia->ejecutar($id);
            return response()->json([
                'mensaje' => 'Evidencia obtenida correctamente.',
                'datos' => new EvidenciaResource($evidencia)
            ], 200);
        } catch (EvidenciaNoEncontrada $e) {
            return response()->json(['mensaje' => $e->getMessage()], 404);
        }
    }

    #[OA\Delete(
        path: '/api/evidencias/{evidencia}',
        operationId: 'eliminarEvidencia',
        description: 'Elimina una evidencia y su archivo físico del servidor',
        summary: 'Eliminar Evidencia',
        security: [['bearerAuth' => []]],
        tags: ['Evidencias']
    )]
    #[OA\Parameter(name: 'evidencia', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Evidencia eliminada')]
    #[OA\Response(response: 404, description: 'No encontrada')]
    public function destroy(int $id): JsonResponse
    {
        try {
            $this->eliminarEvidencia->ejecutar($id);
            return response()->json(['mensaje' => 'Evidencia y archivo físico eliminados correctamente.'], 200);
        } catch (EvidenciaNoEncontrada $e) {
            return response()->json(['mensaje' => $e->getMessage()], 404);
        }
    }
}
