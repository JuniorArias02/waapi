<?php

namespace App\Modulos\CasosPrueba\Dominio\Enumeraciones;

enum EstadoCasoPrueba: string
{
    case BORRADOR = 'borrador';
    case ACTIVO = 'activo';
    case OBSOLETO = 'obsoleto';
}
