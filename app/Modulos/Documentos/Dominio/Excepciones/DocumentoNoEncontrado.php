<?php

namespace App\Modulos\Documentos\Dominio\Excepciones;

use Exception;

class DocumentoNoEncontrado extends Exception
{
    public function __construct(string $message = "El documento solicitado no fue encontrado.")
    {
        parent::__construct($message);
    }
}
