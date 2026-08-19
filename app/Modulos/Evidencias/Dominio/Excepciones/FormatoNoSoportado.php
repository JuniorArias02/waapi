<?php

namespace App\Modulos\Evidencias\Dominio\Excepciones;

use Exception;

class FormatoNoSoportado extends Exception
{
    public function __construct(string $extension)
    {
        parent::__construct("El formato de archivo '{$extension}' no está soportado.");
    }
}
