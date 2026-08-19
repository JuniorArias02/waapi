<?php

namespace App\Modulos\CiclosPrueba\Dominio\Enumeraciones;

enum EstadoCicloPrueba: string
{
    case PLANIFICADO = 'planificado';
    case EN_EJECUCION = 'en_ejecucion';
    case PAUSADO = 'pausado';
    case FINALIZADO = 'finalizado';
    case CANCELADO = 'cancelado';
}
