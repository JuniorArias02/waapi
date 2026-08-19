<?php

namespace App\Modulos\Requerimientos\Aplicacion\CasosDeUso;

use App\Modulos\Requerimientos\Aplicacion\DTO\ActualizarRequerimientoDTO;
use App\Modulos\Requerimientos\Dominio\Entidades\Requerimiento;
use App\Modulos\Requerimientos\Dominio\Excepciones\CodigoRequerimientoDuplicado;
use App\Modulos\Requerimientos\Dominio\Excepciones\RequerimientoNoEncontrado;
use App\Modulos\Requerimientos\Dominio\Interfaces\RepositorioRequerimiento;

class ActualizarRequerimiento
{
    private RepositorioRequerimiento $repositorio;

    public function __construct(RepositorioRequerimiento $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * @throws RequerimientoNoEncontrado
     * @throws CodigoRequerimientoDuplicado
     */
    public function ejecutar(ActualizarRequerimientoDTO $dto): Requerimiento
    {
        $requerimiento = $this->repositorio->buscarPorId($dto->getId());

        if (!$requerimiento) {
            throw new RequerimientoNoEncontrado();
        }

        if ($this->repositorio->existeCodigoEnProyecto($dto->getProyectoId(), $dto->getCodigo(), $dto->getId())) {
            throw new CodigoRequerimientoDuplicado();
        }

        $requerimiento->actualizarDatos(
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
