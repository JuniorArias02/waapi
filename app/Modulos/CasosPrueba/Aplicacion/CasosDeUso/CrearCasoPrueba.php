<?php

namespace App\Modulos\CasosPrueba\Aplicacion\CasosDeUso;

use App\Modulos\CasosPrueba\Aplicacion\DTO\CrearCasoPruebaDTO;
use App\Modulos\CasosPrueba\Dominio\Entidades\CasoPrueba;
use App\Modulos\CasosPrueba\Dominio\Entidades\PasoCasoPrueba;
use App\Modulos\CasosPrueba\Dominio\Excepciones\CodigoCasoPruebaDuplicado;
use App\Modulos\CasosPrueba\Dominio\Interfaces\RepositorioCasoPrueba;

class CrearCasoPrueba
{
    private RepositorioCasoPrueba $repositorio;

    public function __construct(RepositorioCasoPrueba $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * @throws CodigoCasoPruebaDuplicado
     */
    public function ejecutar(CrearCasoPruebaDTO $dto): CasoPrueba
    {
        if ($this->repositorio->existeCodigoEnProyecto($dto->getProyectoId(), $dto->getCodigo())) {
            throw new CodigoCasoPruebaDuplicado();
        }

        $pasos = [];
        foreach ($dto->getPasos() as $pasoDTO) {
            $pasos[] = new PasoCasoPrueba(
                null,
                null,
                $pasoDTO->getOrden(),
                $pasoDTO->getDescripcion(),
                $pasoDTO->getResultadoEsperado()
            );
        }

        $caso = new CasoPrueba(
            null,
            $dto->getProyectoId(),
            $dto->getRequerimientoId(),
            $dto->getCodigo(),
            $dto->getTitulo(),
            $dto->getDescripcion(),
            $dto->getPrecondiciones(),
            $dto->getResultadoEsperado(),
            $dto->getPrioridad(),
            $dto->getTipo(),
            $dto->getEstado(),
            $pasos
        );

        return $this->repositorio->guardar($caso);
    }
}
