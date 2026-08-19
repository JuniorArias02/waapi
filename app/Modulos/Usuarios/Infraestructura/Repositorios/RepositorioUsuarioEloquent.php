<?php

namespace App\Modulos\Usuarios\Infraestructura\Repositorios;

use App\Modulos\Usuarios\Dominio\Entidades\Usuario;
use App\Modulos\Usuarios\Dominio\Interfaces\RepositorioUsuario;
use App\Modulos\Usuarios\Infraestructura\Modelos\UsuarioModelo;

class RepositorioUsuarioEloquent implements RepositorioUsuario
{
    public function buscarPorId(int $id): ?Usuario
    {
        $modelo = UsuarioModelo::find($id);

        if (!$modelo) {
            return null;
        }

        return $this->mapearADominio($modelo);
    }

    public function buscarPorEmail(string $email): ?Usuario
    {
        $modelo = UsuarioModelo::where('email', $email)->first();

        if (!$modelo) {
            return null;
        }

        return $this->mapearADominio($modelo);
    }

    public function guardar(Usuario $usuario): Usuario
    {
        if ($usuario->getId()) {
            $modelo = UsuarioModelo::find($usuario->getId());
        } else {
            $modelo = new UsuarioModelo();
        }

        $modelo->nombre = $usuario->getNombre();
        $modelo->email = $usuario->getEmail();
        $modelo->activo = $usuario->estaActivo();
        
        if ($usuario->getPassword() && !$modelo->exists) {
            $modelo->password = $usuario->getPassword();
        }

        $modelo->save();

        return $this->mapearADominio($modelo);
    }

    public function actualizarPassword(int $id, string $nuevoPasswordHash): void
    {
        UsuarioModelo::where('id', $id)->update([
            'password' => $nuevoPasswordHash
        ]);
    }

    private function mapearADominio(UsuarioModelo $modelo): Usuario
    {
        return new Usuario(
            $modelo->id,
            $modelo->nombre,
            $modelo->email,
            $modelo->password,
            (bool) $modelo->activo,
            $modelo->created_at ? clone $modelo->created_at : null,
            $modelo->updated_at ? clone $modelo->updated_at : null
        );
    }
}
