<?php

namespace App\Modulos\Evidencias\Dominio\Excepciones;

use Exception;

class TamanoExcedido extends Exception
{
    public function __construct(int $maxMb)
    {
        parent::__construct("El archivo excede el tamaño máximo permitido de {$maxMb}MB.");
    }
}
