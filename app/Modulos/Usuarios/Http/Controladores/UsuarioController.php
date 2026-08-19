<?php

namespace App\Modulos\Usuarios\Http\Controladores;

use App\Modulos\Core\Http\Controladores\Controller;
use App\Modulos\Usuarios\Aplicacion\CasosDeUso\ActualizarUsuario;
use App\Modulos\Usuarios\Aplicacion\CasosDeUso\CambiarPassword;
use App\Modulos\Usuarios\Aplicacion\CasosDeUso\ObtenerUsuarioActual;
use App\Modulos\Usuarios\Aplicacion\DTO\ActualizarUsuarioDTO;
use App\Modulos\Usuarios\Dominio\Excepciones\UsuarioNoEncontrado;
use App\Modulos\Usuarios\Http\Requests\ActualizarUsuarioRequest;
use App\Modulos\Usuarios\Http\Requests\CambiarPasswordRequest;
use App\Modulos\Usuarios\Http\Resources\UsuarioResource;
use Illuminate\Http\JsonResponse;
use InvalidArgumentException;
use OpenApi\Attributes as OA;

class UsuarioController extends Controller
{
    private ObtenerUsuarioActual $obtenerUsuarioActual;
    private ActualizarUsuario $actualizarUsuario;
    private CambiarPassword $cambiarPassword;

    public function __construct(
        ObtenerUsuarioActual $obtenerUsuarioActual,
        ActualizarUsuario $actualizarUsuario,
        CambiarPassword $cambiarPassword
    ) {
        $this->obtenerUsuarioActual = $obtenerUsuarioActual;
        $this->actualizarUsuario = $actualizarUsuario;
        $this->cambiarPassword = $cambiarPassword;
    }

    #[OA\Get(
        path: '/api/usuarios/perfil',
        operationId: 'obtenerPerfil',
        description: 'Obtiene los datos del usuario autenticado actualmente',
        summary: 'Obtener perfil',
        security: [['bearerAuth' => []]],
        tags: ['Usuarios']
    )]
    #[OA\Response(
        response: 200,
        description: 'Perfil obtenido correctamente',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'mensaje', type: 'string', example: 'Perfil obtenido correctamente.'),
                new OA\Property(
                    property: 'datos',
                    properties: [
                        new OA\Property(property: 'id', type: 'integer', example: 1),
                        new OA\Property(property: 'nombre', type: 'string', example: 'Administrador'),
                        new OA\Property(property: 'email', type: 'string', example: 'admin@example.com'),
                        new OA\Property(property: 'activo', type: 'boolean', example: true),
                        new OA\Property(property: 'creado_el', type: 'string', example: '2026-08-14 14:30:00'),
                        new OA\Property(property: 'actualizado_el', type: 'string', example: '2026-08-14 14:30:00')
                    ],
                    type: 'object'
                )
            ]
        )
    )]
    #[OA\Response(response: 401, description: 'No autenticado')]
    public function perfil(): JsonResponse
    {
        try {
            $usuario = $this->obtenerUsuarioActual->ejecutar(auth('api')->id());

            return response()->json([
                'mensaje' => 'Perfil obtenido correctamente.',
                'datos' => new UsuarioResource($usuario)
            ], 200);
        } catch (UsuarioNoEncontrado $e) {
            return response()->json([
                'mensaje' => $e->getMessage()
            ], 404);
        }
    }

    #[OA\Put(
        path: '/api/usuarios/perfil',
        operationId: 'actualizarPerfil',
        description: 'Actualiza los datos básicos del usuario autenticado',
        summary: 'Actualizar perfil',
        security: [['bearerAuth' => []]],
        tags: ['Usuarios']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['nombre', 'email'],
            properties: [
                new OA\Property(property: 'nombre', type: 'string', example: 'Nuevo Nombre'),
                new OA\Property(property: 'email', type: 'string', format: 'email', example: 'nuevo@example.com')
            ]
        )
    )]
    #[OA\Response(
        response: 200,
        description: 'Perfil actualizado correctamente',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'mensaje', type: 'string', example: 'Perfil actualizado correctamente.'),
                new OA\Property(
                    property: 'datos',
                    properties: [
                        new OA\Property(property: 'id', type: 'integer', example: 1),
                        new OA\Property(property: 'nombre', type: 'string', example: 'Nuevo Nombre'),
                        new OA\Property(property: 'email', type: 'string', example: 'nuevo@example.com'),
                        new OA\Property(property: 'activo', type: 'boolean', example: true),
                        new OA\Property(property: 'creado_el', type: 'string', example: '2026-08-14 14:30:00'),
                        new OA\Property(property: 'actualizado_el', type: 'string', example: '2026-08-14 14:35:00')
                    ],
                    type: 'object'
                )
            ]
        )
    )]
    #[OA\Response(response: 401, description: 'No autenticado')]
    #[OA\Response(response: 422, description: 'Error de validación')]
    public function actualizar(ActualizarUsuarioRequest $request): JsonResponse
    {
        try {
            $dto = new ActualizarUsuarioDTO(
                auth('api')->id(),
                $request->input('nombre'),
                $request->input('email')
            );

            $usuario = $this->actualizarUsuario->ejecutar($dto);

            return response()->json([
                'mensaje' => 'Perfil actualizado correctamente.',
                'datos' => new UsuarioResource($usuario)
            ], 200);
        } catch (UsuarioNoEncontrado $e) {
            return response()->json([
                'mensaje' => $e->getMessage()
            ], 404);
        }
    }

    #[OA\Put(
        path: '/api/usuarios/perfil/password',
        operationId: 'cambiarPassword',
        description: 'Cambia la contraseña del usuario autenticado',
        summary: 'Cambiar contraseña',
        security: [['bearerAuth' => []]],
        tags: ['Usuarios']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['password_actual', 'nuevo_password', 'nuevo_password_confirmation'],
            properties: [
                new OA\Property(property: 'password_actual', type: 'string', format: 'password', example: 'password123'),
                new OA\Property(property: 'nuevo_password', type: 'string', format: 'password', example: 'passwordNuevo456'),
                new OA\Property(property: 'nuevo_password_confirmation', type: 'string', format: 'password', example: 'passwordNuevo456')
            ]
        )
    )]
    #[OA\Response(
        response: 200,
        description: 'Contraseña actualizada correctamente',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'mensaje', type: 'string', example: 'Contraseña actualizada correctamente.')
            ]
        )
    )]
    #[OA\Response(
        response: 400,
        description: 'Contraseña actual incorrecta',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'mensaje', type: 'string', example: 'La contraseña actual proporcionada es incorrecta.')
            ]
        )
    )]
    #[OA\Response(response: 401, description: 'No autenticado')]
    #[OA\Response(response: 422, description: 'Error de validación')]
    public function cambiarPasswordMetodo(CambiarPasswordRequest $request): JsonResponse
    {
        try {
            $this->cambiarPassword->ejecutar(
                auth('api')->id(),
                $request->input('password_actual'),
                $request->input('nuevo_password')
            );

            return response()->json([
                'mensaje' => 'Contraseña actualizada correctamente.'
            ], 200);
        } catch (UsuarioNoEncontrado $e) {
            return response()->json([
                'mensaje' => $e->getMessage()
            ], 404);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'mensaje' => $e->getMessage()
            ], 400);
        }
    }
}
