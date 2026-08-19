<?php

namespace App\Modulos\Documentos\Dominio\Excepciones;

use Exception;

class FormatoDocumentoNoSoportado extends Exception
{
    public function __construct(string $extension)
    {
        parent::__construct("El formato de documento '{$extension}' no está soportado.");
    }
}
