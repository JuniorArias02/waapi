<?php

namespace App\Modulos\Empresas\Aplicacion\CasosDeUso;

use App\Modulos\Empresas\Aplicacion\DTO\ActualizarEmpresaDTO;
use App\Modulos\Empresas\Dominio\Entidades\Empresa;
use App\Modulos\Empresas\Dominio\Excepciones\EmpresaNoEncontrada;
use App\Modulos\Empresas\Dominio\Interfaces\RepositorioEmpresa;

class ActualizarEmpresa
{
    private RepositorioEmpresa $repositorio;

    public function __construct(RepositorioEmpresa $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * @throws EmpresaNoEncontrada
     */
    public function ejecutar(ActualizarEmpresaDTO $dto): Empresa
    {
        $empresa = $this->repositorio->buscarPorId($dto->getId());

        if (!$empresa) {
            throw new EmpresaNoEncontrada();
        }

        $empresa->actualizarDatos(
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
