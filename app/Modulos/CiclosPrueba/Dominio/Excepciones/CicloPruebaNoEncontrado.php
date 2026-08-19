<?php

namespace App\Modulos\CiclosPrueba\Dominio\Excepciones;

use Exception;

class CicloPruebaNoEncontrado extends Exception
{
    public function __construct(string $message = "El ciclo de prueba solicitado no fue encontrado.")
    {
        parent::__construct($message);
    }
}
