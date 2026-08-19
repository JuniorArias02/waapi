<?php

namespace App\Modulos\Ejecuciones\Aplicacion\CasosDeUso;

use App\Modulos\Ejecuciones\Aplicacion\DTO\ActualizarEjecucionDTO;
use App\Modulos\Ejecuciones\Dominio\Entidades\EjecucionCasoPrueba;
use App\Modulos\Ejecuciones\Dominio\Excepciones\EjecucionNoEncontrada;
use App\Modulos\Ejecuciones\Dominio\Interfaces\RepositorioEjecucion;

class ActualizarEjecucion
{
    private RepositorioEjecucion $repositorio;

    public function __construct(RepositorioEjecucion $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * @throws EjecucionNoEncontrada
     */
    public function ejecutar(ActualizarEjecucionDTO $dto): EjecucionCasoPrueba
    {
        $ejecucion = $this->repositorio->buscarPorId($dto->getId());

        if (!$ejecucion) {
            throw new EjecucionNoEncontrada();
        }

        $ejecucion->actualizarDatos(
            $dto->getSedeId(),
            $dto->getResultado(),
            $dto->getObservaciones(),
            $dto->getFechaEjecucion(),
            $dto->getDuracionSegundos()
        );

        return $this->repositorio->guardar($ejecucion);
    }
}
