<?php

namespace App\Modulos\Versiones\Dominio\Enumeraciones;

enum EstadoVersion: string
{
    case PLANIFICADA = 'planificada';
    case EN_DESARROLLO = 'en_desarrollo';
    case EN_PRUEBAS = 'en_pruebas';
    case LIBERADA = 'liberada';
    case OBSOLETA = 'obsoleta';
}
