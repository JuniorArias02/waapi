<?php

namespace App\Modulos\Incidencias\Aplicacion\CasosDeUso;

use App\Modulos\Incidencias\Aplicacion\DTO\CrearIncidenciaDTO;
use App\Modulos\Incidencias\Dominio\Entidades\Incidencia;
use App\Modulos\Incidencias\Dominio\Excepciones\CodigoIncidenciaDuplicado;
use App\Modulos\Incidencias\Dominio\Interfaces\RepositorioIncidencia;

class CrearIncidencia
{
    private RepositorioIncidencia $repositorio;

    public function __construct(RepositorioIncidencia $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * @throws CodigoIncidenciaDuplicado
     */
    public function ejecutar(CrearIncidenciaDTO $dto): Incidencia
    {
        if ($this->repositorio->existeCodigoEnProyecto($dto->getCodigo(), $dto->getProyectoId())) {
            throw new CodigoIncidenciaDuplicado();
        }

        $incidencia = new Incidencia(
            null,
            $dto->getProyectoId(),
            $dto->getRequerimientoId(),
            $dto->getCasoPruebaId(),
            $dto->getEjecucionId(),
            $dto->getSedeId(),
            $dto->getCodigo(),
            $dto->getTitulo(),
            $dto->getDescripcion(),
            $dto->getPasosReproduccion(),
            $dto->getResultadoEsperado(),
            $dto->getResultadoObtenido(),
            $dto->getSeveridad(),
            $dto->getPrioridad(),
            $dto->getEstado(),
            $dto->getFechaReporte(),
            $dto->getFechaResolucion(),
            $dto->getSolucionAplicada(),
            $dto->getObservaciones(),
            []
        );

        return $this->repositorio->guardar($incidencia, $dto->getEtiquetas());
    }
}
