<?php

namespace App\Modulos\Ejecuciones\Aplicacion\CasosDeUso;

use App\Modulos\Ejecuciones\Aplicacion\DTO\CrearEjecucionDTO;
use App\Modulos\Ejecuciones\Dominio\Entidades\EjecucionCasoPrueba;
use App\Modulos\Ejecuciones\Dominio\Interfaces\RepositorioEjecucion;

class CrearEjecucion
{
    private RepositorioEjecucion $repositorio;

    public function __construct(RepositorioEjecucion $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    public function ejecutar(CrearEjecucionDTO $dto): EjecucionCasoPrueba
    {
        $ejecucion = new EjecucionCasoPrueba(
            null,
            $dto->getCicloPruebaId(),
            $dto->getCasoPruebaId(),
            $dto->getSedeId(),
            $dto->getResultado(),
            $dto->getObservaciones(),
            $dto->getFechaEjecucion(),
            $dto->getDuracionSegundos()
        );

        return $this->repositorio->guardar($ejecucion);
    }
}
