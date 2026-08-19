<?php

namespace App\Modulos\Proyectos\Aplicacion\CasosDeUso;

use App\Modulos\Proyectos\Aplicacion\DTO\ActualizarProyectoDTO;
use App\Modulos\Proyectos\Dominio\Entidades\Proyecto;
use App\Modulos\Proyectos\Dominio\Excepciones\CodigoProyectoDuplicado;
use App\Modulos\Proyectos\Dominio\Excepciones\ProyectoNoEncontrado;
use App\Modulos\Proyectos\Dominio\Interfaces\RepositorioProyecto;

class ActualizarProyecto
{
    private RepositorioProyecto $repositorio;

    public function __construct(RepositorioProyecto $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * @throws ProyectoNoEncontrado
     * @throws CodigoProyectoDuplicado
     */
    public function ejecutar(ActualizarProyectoDTO $dto): Proyecto
    {
        $proyecto = $this->repositorio->buscarPorId($dto->getId());

        if (!$proyecto) {
            throw new ProyectoNoEncontrado();
        }

        // Si se cambia el código o la empresa, verificamos duplicados
        if ($this->repositorio->existeCodigoEnEmpresa($dto->getEmpresaId(), $dto->getCodigo(), $dto->getId())) {
            throw new CodigoProyectoDuplicado();
        }

        $proyecto->actualizarDatos(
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
