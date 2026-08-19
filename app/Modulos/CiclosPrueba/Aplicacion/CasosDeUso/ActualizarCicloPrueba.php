<?php

namespace App\Modulos\CiclosPrueba\Aplicacion\CasosDeUso;

use App\Modulos\CiclosPrueba\Aplicacion\DTO\ActualizarCicloPruebaDTO;
use App\Modulos\CiclosPrueba\Dominio\Entidades\ActividadCiclo;
use App\Modulos\CiclosPrueba\Dominio\Entidades\CicloPrueba;
use App\Modulos\CiclosPrueba\Dominio\Excepciones\CicloPruebaNoEncontrado;
use App\Modulos\CiclosPrueba\Dominio\Interfaces\RepositorioCicloPrueba;

class ActualizarCicloPrueba
{
    private RepositorioCicloPrueba $repositorio;

    public function __construct(RepositorioCicloPrueba $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * @throws CicloPruebaNoEncontrado
     */
    public function ejecutar(ActualizarCicloPruebaDTO $dto): CicloPrueba
    {
        $ciclo = $this->repositorio->buscarPorId($dto->getId());

        if (!$ciclo) {
            throw new CicloPruebaNoEncontrado();
        }

        $nuevasActividades = [];
        foreach ($dto->getActividades() as $actividadDTO) {
            $nuevasActividades[] = new ActividadCiclo(
                null,
                $dto->getId(),
                $actividadDTO->getOrden(),
                $actividadDTO->getTitulo(),
                $actividadDTO->getDescripcion(),
                $actividadDTO->getTipo(),
                $actividadDTO->getResultado(),
                $actividadDTO->getFechaInicio(),
                $actividadDTO->getFechaFin(),
                $actividadDTO->getObservaciones()
            );
        }

        $ciclo->actualizarDatos(
            $dto->getVersionId(),
            $dto->getNombre(),
            $dto->getDescripcion(),
            $dto->getTipo(),
            $dto->getEstado(),
            $dto->getFechaInicio(),
            $dto->getFechaFin(),
            $dto->getObjetivo(),
            $dto->getAlcance(),
            $dto->getConclusion(),
            $dto->getObservaciones(),
            $nuevasActividades
        );

        return $this->repositorio->guardar($ciclo);
    }
}
