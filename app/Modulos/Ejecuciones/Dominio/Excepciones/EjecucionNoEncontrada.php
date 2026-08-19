<?php

namespace App\Modulos\Ejecuciones\Dominio\Excepciones;

use Exception;

class EjecucionNoEncontrada extends Exception
{
    public function __construct(string $message = "La ejecución solicitada no fue encontrada.")
    {
        parent::__construct($message);
    }
}
