<?php

namespace App\Modulos\Usuarios\Dominio\Excepciones;

use Exception;

class UsuarioNoEncontrado extends Exception
{
    public function __construct(string $message = "El usuario solicitado no fue encontrado.")
    {
        parent::__construct($message);
    }
}
