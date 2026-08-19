<?php

namespace App\Modulos\Documentos\Dominio\Enumeraciones;

enum TipoDocumento: string
{
    case INFORME = 'informe';
    case ESPECIFICACION = 'especificacion';
    case MANUAL = 'manual';
    case OTRO = 'otro';
}
