<?php

namespace App\Modulos\Usuarios\Aplicacion\CasosDeUso;

use App\Modulos\Usuarios\Dominio\Excepciones\UsuarioNoEncontrado;
use App\Modulos\Usuarios\Dominio\Interfaces\RepositorioUsuario;
use Illuminate\Support\Facades\Hash;
use InvalidArgumentException;

class CambiarPassword
{
    private RepositorioUsuario $repositorio;

    public function __construct(RepositorioUsuario $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * @throws UsuarioNoEncontrado
     * @throws InvalidArgumentException
     */
    public function ejecutar(int $id, string $passwordActual, string $nuevoPassword): void
    {
        $usuario = $this->repositorio->buscarPorId($id);

        if (!$usuario) {
            throw new UsuarioNoEncontrado();
        }

        if (!Hash::check($passwordActual, $usuario->getPassword())) {
            throw new InvalidArgumentException('La contraseña actual proporcionada es incorrecta.');
        }

        $nuevoPasswordHash = Hash::make($nuevoPassword);
        
        $this->repositorio->actualizarPassword($id, $nuevoPasswordHash);
    }
}
