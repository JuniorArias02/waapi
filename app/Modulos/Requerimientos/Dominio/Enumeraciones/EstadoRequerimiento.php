<?php

namespace App\Modulos\Requerimientos\Dominio\Enumeraciones;

enum EstadoRequerimiento: string
{
    case PENDIENTE = 'pendiente';
    case EN_ANALISIS = 'en_analisis';
    case APROBADO = 'aprobado';
    case RECHAZADO = 'rechazado';
    case COMPLETADO = 'completado';
}
