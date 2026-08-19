<?php

namespace App\Modulos\Incidencias\Dominio\Enumeraciones;

enum SeveridadIncidencia: string
{
    case LEVE = 'leve';
    case MODERADA = 'moderada';
    case MAYOR = 'mayor';
    case CRITICA = 'critica';
}
