<?php

namespace App\Modulos\Documentos\Aplicacion\CasosDeUso;

use App\Modulos\Documentos\Dominio\Interfaces\RepositorioDocumento;
use App\Modulos\Documentos\Dominio\Entidades\Documento;

class ListarDocumentos
{
    private RepositorioDocumento $repositorio;

    public function __construct(RepositorioDocumento $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * @return Documento[]
     */
    public function ejecutar(
        ?int $proyectoId = null,
        ?int $cicloPruebaId = null,
        ?int $requerimientoId = null
    ): array {
        return $this->repositorio->obtenerTodos(
            $proyectoId,
            $cicloPruebaId,
            $requerimientoId
        );
    }
}
