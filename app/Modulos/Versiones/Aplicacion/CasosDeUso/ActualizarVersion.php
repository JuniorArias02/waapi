<?php

namespace App\Modulos\Versiones\Aplicacion\CasosDeUso;

use App\Modulos\Versiones\Aplicacion\DTO\ActualizarVersionDTO;
use App\Modulos\Versiones\Dominio\Entidades\Version;
use App\Modulos\Versiones\Dominio\Excepciones\CodigoVersionDuplicado;
use App\Modulos\Versiones\Dominio\Excepciones\VersionNoEncontrada;
use App\Modulos\Versiones\Dominio\Interfaces\RepositorioVersion;

class ActualizarVersion
{
    private RepositorioVersion $repositorio;

    public function __construct(RepositorioVersion $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * @throws VersionNoEncontrada
     * @throws CodigoVersionDuplicado
     */
    public function ejecutar(ActualizarVersionDTO $dto): Version
    {
        $versionObj = $this->repositorio->buscarPorId($dto->getId());

        if (!$versionObj) {
            throw new VersionNoEncontrada();
        }

        if ($this->repositorio->existeVersionEnProyecto($dto->getProyectoId(), $dto->getVersion(), $dto->getId())) {
            throw new CodigoVersionDuplicado();
        }

        $versionObj->actualizarDatos(
            $dto->getNombre(),
            $dto->getVersion(),
            $dto->getDescripcion(),
            $dto->getFechaLanzamiento(),
            $dto->getEstado(),
            $dto->getObservaciones()
        );

        return $this->repositorio->guardar($versionObj);
    }
}
