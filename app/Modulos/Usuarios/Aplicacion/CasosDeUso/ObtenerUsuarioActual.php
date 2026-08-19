<?php

namespace App\Modulos\Usuarios\Aplicacion\CasosDeUso;

use App\Modulos\Usuarios\Dominio\Entidades\Usuario;
use App\Modulos\Usuarios\Dominio\Excepciones\UsuarioNoEncontrado;
use App\Modulos\Usuarios\Dominio\Interfaces\RepositorioUsuario;

class ObtenerUsuarioActual
{
    private RepositorioUsuario $repositorio;

    public function __construct(RepositorioUsuario $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * @throws UsuarioNoEncontrado
     */
    public function ejecutar(int $id): Usuario
    {
        $usuario = $this->repositorio->buscarPorId($id);

        if (!$usuario) {
            throw new UsuarioNoEncontrado();
        }

        return $usuario;
    }
}
