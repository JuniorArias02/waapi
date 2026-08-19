<?php

namespace App\Modulos\Incidencias\Dominio\Excepciones;

use Exception;

class CodigoIncidenciaDuplicado extends Exception
{
    public function __construct(string $message = "Ya existe una incidencia con este código en el proyecto especificado.")
    {
        parent::__construct($message);
    }
}
