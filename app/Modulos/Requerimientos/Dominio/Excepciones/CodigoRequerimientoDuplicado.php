<?php

namespace App\Modulos\Requerimientos\Dominio\Excepciones;

use Exception;

class CodigoRequerimientoDuplicado extends Exception
{
    public function __construct(string $message = "Ya existe un requerimiento con este código para el proyecto especificado.")
    {
        parent::__construct($message);
    }
}
