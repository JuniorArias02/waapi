<?php

namespace App\Modulos\Evidencias\Aplicacion\CasosDeUso;

use App\Modulos\Evidencias\Dominio\Entidades\Evidencia;
use App\Modulos\Evidencias\Dominio\Excepciones\EvidenciaNoEncontrada;
use App\Modulos\Evidencias\Dominio\Interfaces\RepositorioEvidencia;

class ObtenerEvidencia
{
    private RepositorioEvidencia $repositorio;

    public function __construct(RepositorioEvidencia $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * @throws EvidenciaNoEncontrada
     */
    public function ejecutar(int $id): Evidencia
    {
        $evidencia = $this->repositorio->buscarPorId($id);

        if (!$evidencia) {
            throw new EvidenciaNoEncontrada();
        }

        return $evidencia;
    }
}
