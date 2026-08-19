<?php

namespace App\Modulos\Documentos\Http\Controladores;

use App\Modulos\Core\Http\Controladores\Controller;
use App\Modulos\Documentos\Aplicacion\CasosDeUso\EliminarDocumento;
use App\Modulos\Documentos\Aplicacion\CasosDeUso\ListarDocumentos;
use App\Modulos\Documentos\Aplicacion\CasosDeUso\ObtenerDocumento;
use App\Modulos\Documentos\Aplicacion\CasosDeUso\SubirDocumento;
use App\Modulos\Documentos\Aplicacion\DTO\SubirDocumentoDTO;
use App\Modulos\Documentos\Dominio\Enumeraciones\TipoDocumento;
use App\Modulos\Documentos\Dominio\Excepciones\DocumentoNoEncontrado;
use App\Modulos\Documentos\Http\Requests\SubirDocumentoRequest;
use App\Modulos\Documentos\Http\Resources\DocumentoResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class DocumentoController extends Controller
{
    private ListarDocumentos $listarDocumentos;
    private ObtenerDocumento $obtenerDocumento;
    private SubirDocumento $subirDocumento;
    private EliminarDocumento $eliminarDocumento;

    public function __construct(
        ListarDocumentos $listarDocumentos,
        ObtenerDocumento $obtenerDocumento,
        SubirDocumento $subirDocumento,
        EliminarDocumento $eliminarDocumento
    ) {
        $this->listarDocumentos = $listarDocumentos;
        $this->obtenerDocumento = $obtenerDocumento;
        $this->subirDocumento = $subirDocumento;
        $this->eliminarDocumento = $eliminarDocumento;
    }

    #[OA\Get(
        path: '/api/documentos',
        operationId: 'listarDocumentos',
        description: 'Lista todos los documentos. Permite filtrar por proyecto, ciclo o requerimiento.',
        summary: 'Listar Documentos',
        security: [['bearerAuth' => []]],
        tags: ['Documentos']
    )]
    #[OA\Parameter(name: 'proyecto_id', in: 'query', required: false, schema: new OA\Schema(type: 'integer'))]
    #[OA\Parameter(name: 'ciclo_prueba_id', in: 'query', required: false, schema: new OA\Schema(type: 'integer'))]
    #[OA\Parameter(name: 'requerimiento_id', in: 'query', required: false, schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Lista obtenida correctamente')]
    public function index(Request $request): JsonResponse
    {
        $proyectoId = $request->query('proyecto_id') ? (int) $request->query('proyecto_id') : null;
        $cicloPruebaId = $request->query('ciclo_prueba_id') ? (int) $request->query('ciclo_prueba_id') : null;
        $requerimientoId = $request->query('requerimiento_id') ? (int) $request->query('requerimiento_id') : null;
        
        $documentos = $this->listarDocumentos->ejecutar(
            $proyectoId,
            $cicloPruebaId,
            $requerimientoId
        );

        return response()->json([
            'mensaje' => 'Documentos obtenidos correctamente.',
            'datos' => DocumentoResource::collection($documentos)
        ], 200);
    }

    #[OA\Post(
        path: '/api/documentos',
        operationId: 'subirDocumento',
        description: 'Sube un archivo como documento. Usa multipart/form-data.',
        summary: 'Subir Documento',
        security: [['bearerAuth' => []]],
        tags: ['Documentos']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\MediaType(
            mediaType: 'multipart/form-data',
            schema: new OA\Schema(
                required: ['proyecto_id', 'tipo', 'archivo'],
                properties: [
                    new OA\Property(property: 'proyecto_id', type: 'integer', example: 1),
                    new OA\Property(property: 'ciclo_prueba_id', type: 'integer'),
                    new OA\Property(property: 'requerimiento_id', type: 'integer'),
                    new OA\Property(property: 'tipo', type: 'string', example: 'informe'),
                    new OA\Property(property: 'descripcion', type: 'string'),
                    new OA\Property(property: 'archivo', type: 'string', format: 'binary', description: 'El documento a subir')
                ]
            )
        )
    )]
    #[OA\Response(response: 201, description: 'Documento subido correctamente')]
    #[OA\Response(response: 422, description: 'Error validación')]
    public function store(SubirDocumentoRequest $request): JsonResponse
    {
        $dto = new SubirDocumentoDTO(
            $request->input('proyecto_id'),
            $request->input('ciclo_prueba_id'),
            $request->input('requerimiento_id'),
            TipoDocumento::from($request->input('tipo')),
            $request->input('descripcion'),
            $request->file('archivo')
        );

        $documento = $this->subirDocumento->ejecutar($dto);

        return response()->json([
            'mensaje' => 'Documento subido correctamente.',
            'datos' => new DocumentoResource($documento)
        ], 201);
    }

    #[OA\Get(
        path: '/api/documentos/{documento}',
        operationId: 'obtenerDocumento',
        description: 'Obtiene detalles de un documento',
        summary: 'Obtener Documento',
        security: [['bearerAuth' => []]],
        tags: ['Documentos']
    )]
    #[OA\Parameter(name: 'documento', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Documento obtenido')]
    #[OA\Response(response: 404, description: 'No encontrado')]
    public function show(int $id): JsonResponse
    {
        try {
            $documento = $this->obtenerDocumento->ejecutar($id);
            return response()->json([
                'mensaje' => 'Documento obtenido correctamente.',
                'datos' => new DocumentoResource($documento)
            ], 200);
        } catch (DocumentoNoEncontrado $e) {
            return response()->json(['mensaje' => $e->getMessage()], 404);
        }
    }

    #[OA\Delete(
        path: '/api/documentos/{documento}',
        operationId: 'eliminarDocumento',
        description: 'Elimina un documento y su archivo físico del servidor',
        summary: 'Eliminar Documento',
        security: [['bearerAuth' => []]],
        tags: ['Documentos']
    )]
    #[OA\Parameter(name: 'documento', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Documento eliminado')]
    #[OA\Response(response: 404, description: 'No encontrado')]
    public function destroy(int $id): JsonResponse
    {
        try {
            $this->eliminarDocumento->ejecutar($id);
            return response()->json(['mensaje' => 'Documento eliminado correctamente.'], 200);
        } catch (DocumentoNoEncontrado $e) {
            return response()->json(['mensaje' => $e->getMessage()], 404);
        }
    }
}
