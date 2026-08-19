<?php

namespace App\Modulos\Usuarios\Dominio\Interfaces;

use App\Modulos\Usuarios\Dominio\Entidades\Usuario;

interface RepositorioUsuario
{
    public function buscarPorId(int $id): ?Usuario;
    
    public function buscarPorEmail(string $email): ?Usuario;
    
    public function guardar(Usuario $usuario): Usuario;

    public function actualizarPassword(int $id, string $nuevoPasswordHash): void;
}
