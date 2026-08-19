<?php

namespace App\Modulos\Requerimientos\Dominio\Excepciones;

use Exception;

class RequerimientoNoEncontrado extends Exception
{
    public function __construct(string $message = "El requerimiento solicitado no fue encontrado.")
    {
        parent::__construct($message);
    }
}
