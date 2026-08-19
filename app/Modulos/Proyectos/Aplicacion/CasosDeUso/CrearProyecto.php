<?php

namespace App\Modulos\Proyectos\Aplicacion\CasosDeUso;

use App\Modulos\Proyectos\Aplicacion\DTO\CrearProyectoDTO;
use App\Modulos\Proyectos\Dominio\Entidades\Proyecto;
use App\Modulos\Proyectos\Dominio\Excepciones\CodigoProyectoDuplicado;
use App\Modulos\Proyectos\Dominio\Interfaces\RepositorioProyecto;

class CrearProyecto
{
    private RepositorioProyecto $repositorio;

    public function __construct(RepositorioProyecto $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * @throws CodigoProyectoDuplicado
     */
    public function ejecutar(CrearProyectoDTO $dto): Proyecto
    {
        if ($this->repositorio->existeCodigoEnEmpresa($dto->getEmpresaId(), $dto->getCodigo())) {
            throw new CodigoProyectoDuplicado();
        }

        $proyecto = new Proyecto(
            null,
            $dto->getEmpresaId(),
            $dto->getNombre(),
            $dto->getCodigo(),
            $dto->getDescripcion(),
            $dto->getTipo(),
            $dto->getEstado(),
            $dto->getFechaInicio(),
            $dto->getFechaFin(),
            $dto->getObservaciones()
        );

        return $this->repositorio->guardar($proyecto);
    }
}
