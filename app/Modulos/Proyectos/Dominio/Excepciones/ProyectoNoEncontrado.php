<?php

namespace App\Modulos\Proyectos\Dominio\Excepciones;

use Exception;

class ProyectoNoEncontrado extends Exception
{
    public function __construct(string $message = "El proyecto solicitado no fue encontrado.")
    {
        parent::__construct($message);
    }
}
