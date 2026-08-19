<?php

namespace App\Modulos\CiclosPrueba\Dominio\Enumeraciones;

enum TipoActividadCiclo: string
{
    case CONFIGURACION = 'configuracion';
    case EJECUCION = 'ejecucion';
    case REVISION = 'revision';
    case CIERRE = 'cierre';
}
