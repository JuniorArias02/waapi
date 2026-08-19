<?php

namespace App\Modulos\Proyectos\Aplicacion\CasosDeUso;

use App\Modulos\Proyectos\Dominio\Excepciones\ProyectoNoEncontrado;
use App\Modulos\Proyectos\Dominio\Interfaces\RepositorioProyecto;

class EliminarProyecto
{
    private RepositorioProyecto $repositorio;

    public function __construct(RepositorioProyecto $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * @throws ProyectoNoEncontrado
     */
    public function ejecutar(int $id): void
    {
        $proyecto = $this->repositorio->buscarPorId($id);

        if (!$proyecto) {
            throw new ProyectoNoEncontrado();
        }

        $this->repositorio->eliminar($id);
    }
}
