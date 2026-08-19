<?php

namespace App\Modulos\Proyectos\Aplicacion\CasosDeUso;

use App\Modulos\Proyectos\Dominio\Entidades\Proyecto;
use App\Modulos\Proyectos\Dominio\Excepciones\ProyectoNoEncontrado;
use App\Modulos\Proyectos\Dominio\Interfaces\RepositorioProyecto;

class ObtenerProyecto
{
    private RepositorioProyecto $repositorio;

    public function __construct(RepositorioProyecto $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * @throws ProyectoNoEncontrado
     */
    public function ejecutar(int $id): Proyecto
    {
        $proyecto = $this->repositorio->buscarPorId($id);

        if (!$proyecto) {
            throw new ProyectoNoEncontrado();
        }

        return $proyecto;
    }
}
