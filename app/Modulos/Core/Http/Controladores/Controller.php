<?php

namespace App\Modulos\Core\Http\Controladores;

use Illuminate\Routing\Controller as BaseController;
use OpenApi\Attributes as OA;

#[OA\Info(
    version: "1.0.0",
    description: "API para la gestión y seguimiento de actividades de QA (Quality Assurance)",
    title: "QA Manager API",
    contact: new OA\Contact(email: "soporte@qamanager.local")
)]
#[OA\SecurityScheme(
    securityScheme: "bearerAuth",
    type: "http",
    name: "Authorization",
    in: "header",
    bearerFormat: "JWT",
    scheme: "bearer",
    description: "Autenticación mediante JWT. Introduzca el token en el formato: Bearer <token>"
)]
abstract class Controller extends BaseController
{
}
