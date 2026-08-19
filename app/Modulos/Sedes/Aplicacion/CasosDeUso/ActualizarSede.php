<?php

namespace App\Modulos\Sedes\Aplicacion\CasosDeUso;

use App\Modulos\Sedes\Aplicacion\DTO\ActualizarSedeDTO;
use App\Modulos\Sedes\Dominio\Entidades\Sede;
use App\Modulos\Sedes\Dominio\Excepciones\CodigoSedeDuplicado;
use App\Modulos\Sedes\Dominio\Excepciones\SedeNoEncontrada;
use App\Modulos\Sedes\Dominio\Interfaces\RepositorioSede;

class ActualizarSede
{
    private RepositorioSede $repositorio;

    public function __construct(RepositorioSede $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * @throws SedeNoEncontrada
     * @throws CodigoSedeDuplicado
     */
    public function ejecutar(ActualizarSedeDTO $dto): Sede
    {
        $sede = $this->repositorio->buscarPorId($dto->getId());

        if (!$sede) {
            throw new SedeNoEncontrada();
        }

        if ($this->repositorio->existeCodigoEnProyecto($dto->getProyectoId(), $dto->getCodigo(), $dto->getId())) {
            throw new CodigoSedeDuplicado();
        }

        $sede->actualizarDatos(
            $dto->getNombre(),
            $dto->getCodigo(),
            $dto->getDireccion(),
            $dto->getCiudad(),
            $dto->getDepartamento(),
            $dto->getContacto(),
            $dto->getTelefono(),
            $dto->getObservaciones(),
            $dto->isActivo()
        );

        return $this->repositorio->guardar($sede);
    }
}
