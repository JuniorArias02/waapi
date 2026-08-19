<?php

namespace App\Modulos\CasosPrueba\Dominio\Excepciones;

use Exception;

class CodigoCasoPruebaDuplicado extends Exception
{
    public function __construct(string $message = "Ya existe un caso de prueba con este código para el proyecto especificado.")
    {
        parent::__construct($message);
    }
}
