<?php

namespace App\Modulos\Documentos\Aplicacion\CasosDeUso;

use App\Modulos\Documentos\Dominio\Excepciones\DocumentoNoEncontrado;
use App\Modulos\Documentos\Dominio\Interfaces\RepositorioDocumento;
use App\Modulos\Documentos\Dominio\Interfaces\ServicioAlmacenamientoDocumento;

class EliminarDocumento
{
    private RepositorioDocumento $repositorio;
    private ServicioAlmacenamientoDocumento $almacenamiento;

    public function __construct(RepositorioDocumento $repositorio, ServicioAlmacenamientoDocumento $almacenamiento)
    {
        $this->repositorio = $repositorio;
        $this->almacenamiento = $almacenamiento;
    }

    /**
     * @throws DocumentoNoEncontrado
     */
    public function ejecutar(int $id): void
    {
        $documento = $this->repositorio->buscarPorId($id);

        if (!$documento) {
            throw new DocumentoNoEncontrado();
        }

        // Eliminar archivo físico
        $this->almacenamiento->eliminarArchivo($documento->getRuta());

        // Eliminar registro
        $this->repositorio->eliminar($id);
    }
}
