<?php

namespace App\Modulos\Empresas\Aplicacion\CasosDeUso;

use App\Modulos\Empresas\Aplicacion\DTO\CrearEmpresaDTO;
use App\Modulos\Empresas\Dominio\Entidades\Empresa;
use App\Modulos\Empresas\Dominio\Interfaces\RepositorioEmpresa;

class CrearEmpresa
{
    private RepositorioEmpresa $repositorio;

    public function __construct(RepositorioEmpresa $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    public function ejecutar(CrearEmpresaDTO $dto): Empresa
    {
        $empresa = new Empresa(
            null,
            $dto->getNombre(),
            $dto->getIdentificacion(),
            $dto->getContacto(),
            $dto->getEmail(),
            $dto->getTelefono(),
            $dto->getObservaciones(),
            $dto->estaActiva()
        );

        return $this->repositorio->guardar($empresa);
    }
}
