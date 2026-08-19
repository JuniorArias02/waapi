<?php

namespace App\Modulos\CiclosPrueba\Dominio\Enumeraciones;

enum ResultadoActividadCiclo: string
{
    case PENDIENTE = 'pendiente';
    case EN_CURSO = 'en_curso';
    case COMPLETADO = 'completado';
    case FALLIDO = 'fallido';
}
