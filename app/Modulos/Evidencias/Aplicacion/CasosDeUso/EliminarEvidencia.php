<?php

namespace App\Modulos\Evidencias\Aplicacion\CasosDeUso;

use App\Modulos\Evidencias\Dominio\Excepciones\EvidenciaNoEncontrada;
use App\Modulos\Evidencias\Dominio\Interfaces\RepositorioEvidencia;
use App\Modulos\Evidencias\Dominio\Interfaces\ServicioAlmacenamiento;

class EliminarEvidencia
{
    private RepositorioEvidencia $repositorio;
    private ServicioAlmacenamiento $almacenamiento;

    public function __construct(RepositorioEvidencia $repositorio, ServicioAlmacenamiento $almacenamiento)
    {
        $this->repositorio = $repositorio;
        $this->almacenamiento = $almacenamiento;
    }

    /**
     * @throws EvidenciaNoEncontrada
     */
    public function ejecutar(int $id): void
    {
        $evidencia = $this->repositorio->buscarPorId($id);

        if (!$evidencia) {
            throw new EvidenciaNoEncontrada();
        }

        // Eliminar archivo físico
        $this->almacenamiento->eliminarArchivo($evidencia->getRuta());

        // Eliminar registro
        $this->repositorio->eliminar($id);
    }
}
