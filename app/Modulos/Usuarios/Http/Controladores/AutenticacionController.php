<?php

namespace App\Modulos\Usuarios\Http\Controladores;

use App\Modulos\Core\Http\Controladores\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use OpenApi\Attributes as OA;

class AutenticacionController extends Controller
{
    #[OA\Post(
        path: '/api/login',
        operationId: 'login',
        description: 'Autentica al usuario y devuelve un token JWT',
        summary: 'Iniciar sesión',
        tags: ['Autenticación']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['email', 'password'],
            properties: [
                new OA\Property(property: 'email', type: 'string', format: 'email', example: 'admin@example.com'),
                new OA\Property(property: 'password', type: 'string', format: 'password', example: 'password123')
            ]
        )
    )]
    #[OA\Response(
        response: 200,
        description: 'Autenticación exitosa',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'mensaje', type: 'string', example: 'Autenticación exitosa.'),
                new OA\Property(
                    property: 'datos',
                    properties: [
                        new OA\Property(property: 'token', type: 'string', example: 'eyJ0eXAi...'),
                        new OA\Property(property: 'tipo', type: 'string', example: 'bearer'),
                        new OA\Property(property: 'expira_en', type: 'integer', example: 3600)
                    ],
                    type: 'object'
                )
            ]
        )
    )]
    #[OA\Response(
        response: 401,
        description: 'Credenciales inválidas',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'mensaje', type: 'string', example: 'Las credenciales proporcionadas son incorrectas.')
            ]
        )
    )]
    #[OA\Response(
        response: 422,
        description: 'Datos no válidos',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'mensaje', type: 'string', example: 'Los datos enviados no son válidos.'),
                new OA\Property(property: 'errores', type: 'object')
            ]
        )
    )]
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        if (! $token = Auth::guard('api')->attempt($credentials)) {
            return response()->json([
                'mensaje' => 'Las credenciales proporcionadas son incorrectas.'
            ], 401);
        }

        return response()->json([
            'mensaje' => 'Autenticación exitosa.',
            'datos' => [
                'token' => $token,
                'tipo' => 'bearer',
                'expira_en' => Auth::guard('api')->factory()->getTTL() * 60
            ]
        ], 200);
    }
}
