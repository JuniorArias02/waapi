<?php

namespace App\Modulos\Versiones\Dominio\Excepciones;

use Exception;

class VersionNoEncontrada extends Exception
{
    public function __construct(string $message = "La versión solicitada no fue encontrada.")
    {
        parent::__construct($message);
    }
}
