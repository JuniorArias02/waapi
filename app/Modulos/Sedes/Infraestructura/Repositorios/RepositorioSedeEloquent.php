<?php

namespace App\Modulos\Sedes\Infraestructura\Repositorios;

use App\Modulos\Sedes\Dominio\Entidades\Sede;
use App\Modulos\Sedes\Dominio\Interfaces\RepositorioSede;
use App\Modulos\Sedes\Infraestructura\Modelos\SedeModelo;

class RepositorioSedeEloquent implements RepositorioSede
{
    public function obtenerTodas(?int $proyectoId = null): array
    {
        $query = SedeModelo::query()->orderBy('id', 'desc');

        if ($proyectoId !== null) {
            $query->where('proyecto_id', $proyectoId);
        }

        $modelos = $query->get();
        
        return $modelos->map(function (SedeModelo $modelo) {
            return $this->mapearADominio($modelo);
        })->toArray();
    }

    public function buscarPorId(int $id): ?Sede
    {
        $modelo = SedeModelo::find($id);

        if (!$modelo) {
            return null;
        }

        return $this->mapearADominio($modelo);
    }

    public function existeCodigoEnProyecto(int $proyectoId, string $codigo, ?int $excluirSedeId = null): bool
    {
        $query = SedeModelo::where('proyecto_id', $proyectoId)
            ->where('codigo', $codigo);

        if ($excluirSedeId !== null) {
            $query->where('id', '!=', $excluirSedeId);
        }

        return $query->exists();
    }

    public function guardar(Sede $sede): Sede
    {
        if ($sede->getId()) {
            $modelo = SedeModelo::find($sede->getId());
        } else {
            $modelo = new SedeModelo();
        }

        $modelo->proyecto_id = $sede->getProyectoId();
        $modelo->nombre = $sede->getNombre();
        $modelo->codigo = $sede->getCodigo();
        $modelo->direccion = $sede->getDireccion();
        $modelo->ciudad = $sede->getCiudad();
        $modelo->departamento = $sede->getDepartamento();
        $modelo->contacto = $sede->getContacto();
        $modelo->telefono = $sede->getTelefono();
        $modelo->observaciones = $sede->getObservaciones();
        $modelo->activo = $sede->isActivo();

        $modelo->save();

        return $this->mapearADominio($modelo);
    }

    public function eliminar(int $id): void
    {
        SedeModelo::where('id', $id)->delete();
    }

    private function mapearADominio(SedeModelo $modelo): Sede
    {
        return new Sede(
            $modelo->id,
            $modelo->proyecto_id,
            $modelo->nombre,
            $modelo->codigo,
            $modelo->direccion,
            $modelo->ciudad,
            $modelo->departamento,
            $modelo->contacto,
            $modelo->telefono,
            $modelo->observaciones,
            (bool) $modelo->activo,
            $modelo->created_at ? clone $modelo->created_at : null,
            $modelo->updated_at ? clone $modelo->updated_at : null
        );
    }
}
