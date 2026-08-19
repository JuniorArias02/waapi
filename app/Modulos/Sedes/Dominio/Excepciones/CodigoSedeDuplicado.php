<?php

namespace App\Modulos\Sedes\Dominio\Excepciones;

use Exception;

class CodigoSedeDuplicado extends Exception
{
    public function __construct(string $message = "Ya existe una sede con este código para el proyecto especificado.")
    {
        parent::__construct($message);
    }
}
