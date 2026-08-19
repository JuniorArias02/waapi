<?php

namespace App\Modulos\Versiones\Infraestructura\Repositorios;

use App\Modulos\Versiones\Dominio\Entidades\Version;
use App\Modulos\Versiones\Dominio\Enumeraciones\EstadoVersion;
use App\Modulos\Versiones\Dominio\Interfaces\RepositorioVersion;
use App\Modulos\Versiones\Infraestructura\Modelos\VersionModelo;

class RepositorioVersionEloquent implements RepositorioVersion
{
    public function obtenerTodas(?int $proyectoId = null): array
    {
        $query = VersionModelo::query()->orderBy('id', 'desc');

        if ($proyectoId !== null) {
            $query->where('proyecto_id', $proyectoId);
        }

        $modelos = $query->get();
        
        return $modelos->map(function (VersionModelo $modelo) {
            return $this->mapearADominio($modelo);
        })->toArray();
    }

    public function buscarPorId(int $id): ?Version
    {
        $modelo = VersionModelo::find($id);

        if (!$modelo) {
            return null;
        }

        return $this->mapearADominio($modelo);
    }

    public function existeVersionEnProyecto(int $proyectoId, string $version, ?int $excluirVersionId = null): bool
    {
        $query = VersionModelo::where('proyecto_id', $proyectoId)
            ->where('version', $version);

        if ($excluirVersionId !== null) {
            $query->where('id', '!=', $excluirVersionId);
        }

        return $query->exists();
    }

    public function guardar(Version $versionObj): Version
    {
        if ($versionObj->getId()) {
            $modelo = VersionModelo::find($versionObj->getId());
        } else {
            $modelo = new VersionModelo();
        }

        $modelo->proyecto_id = $versionObj->getProyectoId();
        $modelo->nombre = $versionObj->getNombre();
        $modelo->version = $versionObj->getVersion();
        $modelo->descripcion = $versionObj->getDescripcion();
        $modelo->fecha_lanzamiento = $versionObj->getFechaLanzamiento();
        $modelo->estado = $versionObj->getEstado()->value;
        $modelo->observaciones = $versionObj->getObservaciones();

        $modelo->save();

        return $this->mapearADominio($modelo);
    }

    public function eliminar(int $id): void
    {
        VersionModelo::where('id', $id)->delete();
    }

    private function mapearADominio(VersionModelo $modelo): Version
    {
        return new Version(
            $modelo->id,
            $modelo->proyecto_id,
            $modelo->nombre,
            $modelo->version,
            $modelo->descripcion,
            $modelo->fecha_lanzamiento ? clone $modelo->fecha_lanzamiento : null,
            EstadoVersion::from($modelo->estado),
            $modelo->observaciones,
            $modelo->created_at ? clone $modelo->created_at : null,
            $modelo->updated_at ? clone $modelo->updated_at : null
        );
    }
}
