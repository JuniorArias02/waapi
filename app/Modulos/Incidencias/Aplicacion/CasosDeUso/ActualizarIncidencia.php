<?php

namespace App\Modulos\Incidencias\Aplicacion\CasosDeUso;

use App\Modulos\Incidencias\Aplicacion\DTO\ActualizarIncidenciaDTO;
use App\Modulos\Incidencias\Dominio\Entidades\Incidencia;
use App\Modulos\Incidencias\Dominio\Excepciones\IncidenciaNoEncontrada;
use App\Modulos\Incidencias\Dominio\Interfaces\RepositorioIncidencia;

class ActualizarIncidencia
{
    private RepositorioIncidencia $repositorio;

    public function __construct(RepositorioIncidencia $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * @throws IncidenciaNoEncontrada
     */
    public function ejecutar(ActualizarIncidenciaDTO $dto): Incidencia
    {
        $incidencia = $this->repositorio->buscarPorId($dto->getId());

        if (!$incidencia) {
            throw new IncidenciaNoEncontrada();
        }

        $incidencia->actualizarDatos(
            $dto->getTitulo(),
            $dto->getDescripcion(),
            $dto->getPasosReproduccion(),
            $dto->getResultadoEsperado(),
            $dto->getResultadoObtenido(),
            $dto->getSeveridad(),
            $dto->getPrioridad(),
            $dto->getEstado(),
            $dto->getFechaResolucion(),
            $dto->getSolucionAplicada(),
            $dto->getObservaciones(),
            $dto->getEtiquetas()
        );

        return $this->repositorio->guardar($incidencia, $dto->getEtiquetas());
    }
}
