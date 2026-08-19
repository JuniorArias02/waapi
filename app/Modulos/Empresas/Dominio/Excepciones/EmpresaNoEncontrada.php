<?php

namespace App\Modulos\Empresas\Dominio\Excepciones;

use Exception;

class EmpresaNoEncontrada extends Exception
{
    public function __construct(string $message = "La empresa solicitada no fue encontrada.")
    {
        parent::__construct($message);
    }
}
