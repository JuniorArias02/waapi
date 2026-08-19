<?php

namespace App\Modulos\CasosPrueba\Dominio\Excepciones;

use Exception;

class CasoPruebaNoEncontrado extends Exception
{
    public function __construct(string $message = "El caso de prueba solicitado no fue encontrado.")
    {
        parent::__construct($message);
    }
}
