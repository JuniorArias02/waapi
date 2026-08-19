<?php

namespace App\Modulos\Incidencias\Dominio\Enumeraciones;

enum PrioridadIncidencia: string
{
    case BAJA = 'baja';
    case MEDIA = 'media';
    case ALTA = 'alta';
    case CRITICA = 'critica';
}
