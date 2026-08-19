<?php

namespace App\Modulos\Versiones\Dominio\Excepciones;

use Exception;

class CodigoVersionDuplicado extends Exception
{
    public function __construct(string $message = "Ya existe un registro con esta versión para el proyecto especificado.")
    {
        parent::__construct($message);
    }
}
