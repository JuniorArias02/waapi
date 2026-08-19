<?php

namespace App\Modulos\Evidencias\Dominio\Excepciones;

use Exception;

class EvidenciaNoEncontrada extends Exception
{
    public function __construct(string $message = "La evidencia solicitada no fue encontrada.")
    {
        parent::__construct($message);
    }
}
