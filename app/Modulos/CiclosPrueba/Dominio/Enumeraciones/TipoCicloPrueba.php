<?php

namespace App\Modulos\CiclosPrueba\Dominio\Enumeraciones;

enum TipoCicloPrueba: string
{
    case FUNCIONAL = 'funcional';
    case REGRESION = 'regresion';
    case INTEGRACION = 'integracion';
    case HUMO = 'humo';
    case ACEPTACION = 'aceptacion';
}
