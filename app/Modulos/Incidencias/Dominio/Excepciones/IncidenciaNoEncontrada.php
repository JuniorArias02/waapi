<?php

namespace App\Modulos\Incidencias\Dominio\Excepciones;

use Exception;

class IncidenciaNoEncontrada extends Exception
{
    public function __construct(string $message = "La incidencia solicitada no fue encontrada.")
    {
        parent::__construct($message);
    }
}
