<?php

namespace App\Modulos\Ejecuciones\Dominio\Enumeraciones;

enum ResultadoEjecucion: string
{
    case PENDIENTE = 'pendiente';
    case PASO = 'paso';
    case FALLO = 'fallo';
    case BLOQUEADO = 'bloqueado';
    case OMITIDO = 'omitido';
}
