<?php

namespace App\Modulos\Incidencias\Dominio\Enumeraciones;

enum EstadoIncidencia: string
{
    case NUEVA = 'nueva';
    case ASIGNADA = 'asignada';
    case EN_PROGRESO = 'en_progreso';
    case RESUELTA = 'resuelta';
    case CERRADA = 'cerrada';
    case REABIERTA = 'reabierta';
}
