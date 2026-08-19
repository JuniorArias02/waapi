<?php

namespace App\Modulos\Proyectos\Dominio\Excepciones;

use Exception;

class CodigoProyectoDuplicado extends Exception
{
    public function __construct(string $message = "Ya existe un proyecto con este código para la empresa especificada.")
    {
        parent::__construct($message);
    }
}
