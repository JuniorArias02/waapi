<?php

namespace App\Modulos\Requerimientos\Aplicacion\CasosDeUso;

use App\Modulos\Requerimientos\Aplicacion\DTO\CrearRequerimientoDTO;
use App\Modulos\Requerimientos\Dominio\Entidades\Requerimiento;
use App\Modulos\Requerimientos\Dominio\Excepciones\CodigoRequerimientoDuplicado;
use App\Modulos\Requerimientos\Dominio\Interfaces\RepositorioRequerimiento;

class CrearRequerimiento
{
    private RepositorioRequerimiento $repositorio;

    public function __construct(RepositorioRequerimiento $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * @throws CodigoRequerimientoDuplicado
     */
    public function ejecutar(CrearRequerimientoDTO $dto): Requerimiento
    {
        if ($this->repositorio->existeCodigoEnProyecto($dto->getProyectoId(), $dto->getCodigo())) {
            throw new CodigoRequerimientoDuplicado();
        }

        $requerimiento = new Requerimiento(
            null,
            $dto->getProyectoId(),
            $dto->getSedeId(),
            $dto->getCodigo(),
            $dto->getTitulo(),
            $dto->getDescripcion(),
            $dto->getTipo(),
            $dto->getPrioridad(),
            $dto->getEstado(),
            $dto->getSolicitante(),
            $dto->getFechaSolicitud(),
            $dto->getFechaResolucion(),
            $dto->getObservaciones()
        );

        return $this->repositorio->guardar($requerimiento);
    }
}
