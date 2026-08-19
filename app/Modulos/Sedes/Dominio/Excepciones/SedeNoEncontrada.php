<?php

namespace App\Modulos\Sedes\Dominio\Excepciones;

use Exception;

class SedeNoEncontrada extends Exception
{
    public function __construct(string $message = "La sede solicitada no fue encontrada.")
    {
        parent::__construct($message);
    }
}
