<?php

namespace App\Modulos\CasosPrueba\Aplicacion\CasosDeUso;

use App\Modulos\CasosPrueba\Aplicacion\DTO\ActualizarCasoPruebaDTO;
use App\Modulos\CasosPrueba\Dominio\Entidades\CasoPrueba;
use App\Modulos\CasosPrueba\Dominio\Entidades\PasoCasoPrueba;
use App\Modulos\CasosPrueba\Dominio\Excepciones\CodigoCasoPruebaDuplicado;
use App\Modulos\CasosPrueba\Dominio\Excepciones\CasoPruebaNoEncontrado;
use App\Modulos\CasosPrueba\Dominio\Interfaces\RepositorioCasoPrueba;

class ActualizarCasoPrueba
{
    private RepositorioCasoPrueba $repositorio;

    public function __construct(RepositorioCasoPrueba $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * @throws CasoPruebaNoEncontrado
     * @throws CodigoCasoPruebaDuplicado
     */
    public function ejecutar(ActualizarCasoPruebaDTO $dto): CasoPrueba
    {
        $caso = $this->repositorio->buscarPorId($dto->getId());

        if (!$caso) {
            throw new CasoPruebaNoEncontrado();
        }

        if ($this->repositorio->existeCodigoEnProyecto($dto->getProyectoId(), $dto->getCodigo(), $dto->getId())) {
            throw new CodigoCasoPruebaDuplicado();
        }

        $nuevosPasos = [];
        foreach ($dto->getPasos() as $pasoDTO) {
            $nuevosPasos[] = new PasoCasoPrueba(
                null,
                $dto->getId(), // Asociarlo al caso actual
                $pasoDTO->getOrden(),
                $pasoDTO->getDescripcion(),
                $pasoDTO->getResultadoEsperado()
            );
        }

        $caso->actualizarDatos(
            $dto->getRequerimientoId(),
            $dto->getCodigo(),
            $dto->getTitulo(),
            $dto->getDescripcion(),
            $dto->getPrecondiciones(),
            $dto->getResultadoEsperado(),
            $dto->getPrioridad(),
            $dto->getTipo(),
            $dto->getEstado(),
            $nuevosPasos
        );

        return $this->repositorio->guardar($caso);
    }
}
