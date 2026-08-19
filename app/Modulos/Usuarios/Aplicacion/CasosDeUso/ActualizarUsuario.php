<?php

namespace App\Modulos\Usuarios\Aplicacion\CasosDeUso;

use App\Modulos\Usuarios\Aplicacion\DTO\ActualizarUsuarioDTO;
use App\Modulos\Usuarios\Dominio\Entidades\Usuario;
use App\Modulos\Usuarios\Dominio\Excepciones\UsuarioNoEncontrado;
use App\Modulos\Usuarios\Dominio\Interfaces\RepositorioUsuario;

class ActualizarUsuario
{
    private RepositorioUsuario $repositorio;

    public function __construct(RepositorioUsuario $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * @throws UsuarioNoEncontrado
     */
    public function ejecutar(ActualizarUsuarioDTO $dto): Usuario
    {
        $usuario = $this->repositorio->buscarPorId($dto->getId());

        if (!$usuario) {
            throw new UsuarioNoEncontrado();
        }

        $usuario->actualizarDatos($dto->getNombre(), $dto->getEmail());

        return $this->repositorio->guardar($usuario);
    }
}
