<?php

namespace App\Modulos\Documentos\Aplicacion\CasosDeUso;

use App\Modulos\Documentos\Dominio\Entidades\Documento;
use App\Modulos\Documentos\Dominio\Excepciones\DocumentoNoEncontrado;
use App\Modulos\Documentos\Dominio\Interfaces\RepositorioDocumento;

class ObtenerDocumento
{
    private RepositorioDocumento $repositorio;

    public function __construct(RepositorioDocumento $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * @throws DocumentoNoEncontrado
     */
    public function ejecutar(int $id): Documento
    {
        $documento = $this->repositorio->buscarPorId($id);

        if (!$documento) {
            throw new DocumentoNoEncontrado();
        }

        return $documento;
    }
}
