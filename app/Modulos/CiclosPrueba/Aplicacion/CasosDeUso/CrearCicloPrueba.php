<?php

namespace App\Modulos\CiclosPrueba\Aplicacion\CasosDeUso;

use App\Modulos\CiclosPrueba\Aplicacion\DTO\CrearCicloPruebaDTO;
use App\Modulos\CiclosPrueba\Dominio\Entidades\ActividadCiclo;
use App\Modulos\CiclosPrueba\Dominio\Entidades\CicloPrueba;
use App\Modulos\CiclosPrueba\Dominio\Interfaces\RepositorioCicloPrueba;

class CrearCicloPrueba
{
    private RepositorioCicloPrueba $repositorio;

    public function __construct(RepositorioCicloPrueba $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    public function ejecutar(CrearCicloPruebaDTO $dto): CicloPrueba
    {
        $actividades = [];
        foreach ($dto->getActividades() as $actividadDTO) {
            $actividades[] = new ActividadCiclo(
                null,
                null,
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

        $ciclo = new CicloPrueba(
            null,
            $dto->getProyectoId(),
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
            $actividades
        );

        return $this->repositorio->guardar($ciclo);
    }
}
