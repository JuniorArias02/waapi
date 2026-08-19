<?php

namespace App\Modulos\CasosPrueba\Dominio\Enumeraciones;

enum Prioridad: string
{
    case BAJA = 'baja';
    case MEDIA = 'media';
    case ALTA = 'alta';
    case CRITICA = 'critica';
}
