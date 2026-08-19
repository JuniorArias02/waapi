<?php

namespace App\Modulos\Requerimientos\Dominio\Enumeraciones;

enum TipoRequerimiento: string
{
    case FUNCIONALIDAD = 'funcionalidad';
    case MEJORA = 'mejora';
    case CORRECCION = 'correccion';
    case CAMBIO = 'cambio';
}
