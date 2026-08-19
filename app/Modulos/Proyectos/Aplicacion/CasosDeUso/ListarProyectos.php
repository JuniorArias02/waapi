<?php

namespace App\Modulos\Proyectos\Aplicacion\CasosDeUso;

use App\Modulos\Proyectos\Dominio\Interfaces\RepositorioProyecto;
use App\Modulos\Proyectos\Dominio\Entidades\Proyecto;

class ListarProyectos
{
    private RepositorioProyecto $repositorio;

    public function __construct(RepositorioProyecto $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * @param array $filtros ['empresa_id' => int|null, 'nombre' => string|null, 'estado' => string|null, 'nombre_empresa' => string|null]
     * @return Proyecto[]
     */
    public function ejecutar(array $filtros = []): array
    {
        return $this->repositorio->obtenerTodos($filtros);
    }
}
