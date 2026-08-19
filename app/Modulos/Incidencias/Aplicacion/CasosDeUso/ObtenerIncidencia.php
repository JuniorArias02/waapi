<?php

namespace App\Modulos\Incidencias\Aplicacion\CasosDeUso;

use App\Modulos\Incidencias\Dominio\Entidades\Incidencia;
use App\Modulos\Incidencias\Dominio\Excepciones\IncidenciaNoEncontrada;
use App\Modulos\Incidencias\Dominio\Interfaces\RepositorioIncidencia;

class ObtenerIncidencia
{
    private RepositorioIncidencia $repositorio;

    public function __construct(RepositorioIncidencia $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * @throws IncidenciaNoEncontrada
     */
    public function ejecutar(int $id): Incidencia
    {
        $incidencia = $this->repositorio->buscarPorId($id);

        if (!$incidencia) {
            throw new IncidenciaNoEncontrada();
        }

        return $incidencia;
    }
}
