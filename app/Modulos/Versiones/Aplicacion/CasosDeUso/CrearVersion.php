<?php

namespace App\Modulos\Versiones\Aplicacion\CasosDeUso;

use App\Modulos\Versiones\Aplicacion\DTO\CrearVersionDTO;
use App\Modulos\Versiones\Dominio\Entidades\Version;
use App\Modulos\Versiones\Dominio\Excepciones\CodigoVersionDuplicado;
use App\Modulos\Versiones\Dominio\Interfaces\RepositorioVersion;

class CrearVersion
{
    private RepositorioVersion $repositorio;

    public function __construct(RepositorioVersion $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * @throws CodigoVersionDuplicado
     */
    public function ejecutar(CrearVersionDTO $dto): Version
    {
        if ($this->repositorio->existeVersionEnProyecto($dto->getProyectoId(), $dto->getVersion())) {
            throw new CodigoVersionDuplicado();
        }

        $versionObj = new Version(
            null,
            $dto->getProyectoId(),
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
