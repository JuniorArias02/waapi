<?php

namespace App\Modulos\CasosPrueba\Dominio\Enumeraciones;

enum TipoCasoPrueba: string
{
    case FUNCIONAL = 'funcional';
    case REGRESION = 'regresion';
    case RENDIMIENTO = 'rendimiento';
    case SEGURIDAD = 'seguridad';
    case INTEGRACION = 'integracion';
}
