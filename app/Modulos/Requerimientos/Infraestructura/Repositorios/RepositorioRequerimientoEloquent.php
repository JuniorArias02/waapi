<?php

namespace App\Modulos\Requerimientos\Infraestructura\Repositorios;

use App\Modulos\Requerimientos\Dominio\Entidades\Requerimiento;
use App\Modulos\Requerimientos\Dominio\Enumeraciones\EstadoRequerimiento;
use App\Modulos\Requerimientos\Dominio\Enumeraciones\Prioridad;
use App\Modulos\Requerimientos\Dominio\Enumeraciones\TipoRequerimiento;
use App\Modulos\Requerimientos\Dominio\Interfaces\RepositorioRequerimiento;
use App\Modulos\Requerimientos\Infraestructura\Modelos\RequerimientoModelo;

class RepositorioRequerimientoEloquent implements RepositorioRequerimiento
{
    public function obtenerTodos(?int $proyectoId = null, ?int $versionId = null): array
    {
        $query = RequerimientoModelo::query()->orderBy('id', 'desc');

        if ($proyectoId !== null) {
            $query->where('proyecto_id', $proyectoId);
        }

        if ($versionId !== null) {
            $query->whereHas('versiones', function ($q) use ($versionId) {
                $q->where('version_id', $versionId);
            });
        }

        $modelos = $query->get();
        
        return $modelos->map(function (RequerimientoModelo $modelo) {
            return $this->mapearADominio($modelo);
        })->toArray();
    }

    public function buscarPorId(int $id): ?Requerimiento
    {
        $modelo = RequerimientoModelo::find($id);

        if (!$modelo) {
            return null;
        }

        return $this->mapearADominio($modelo);
    }

    public function existeCodigoEnProyecto(int $proyectoId, string $codigo, ?int $excluirRequerimientoId = null): bool
    {
        $query = RequerimientoModelo::where('proyecto_id', $proyectoId)
            ->where('codigo', $codigo);

        if ($excluirRequerimientoId !== null) {
            $query->where('id', '!=', $excluirRequerimientoId);
        }

        return $query->exists();
    }

    public function guardar(Requerimiento $requerimiento): Requerimiento
    {
        if ($requerimiento->getId()) {
            $modelo = RequerimientoModelo::find($requerimiento->getId());
        } else {
            $modelo = new RequerimientoModelo();
        }

        $modelo->proyecto_id = $requerimiento->getProyectoId();
        $modelo->sede_id = $requerimiento->getSedeId();
        $modelo->codigo = $requerimiento->getCodigo();
        $modelo->titulo = $requerimiento->getTitulo();
        $modelo->descripcion = $requerimiento->getDescripcion();
        $modelo->tipo = $requerimiento->getTipo()->value;
        $modelo->prioridad = $requerimiento->getPrioridad()->value;
        $modelo->estado = $requerimiento->getEstado()->value;
        $modelo->solicitante = $requerimiento->getSolicitante();
        $modelo->fecha_solicitud = $requerimiento->getFechaSolicitud();
        $modelo->fecha_resolucion = $requerimiento->getFechaResolucion();
        $modelo->observaciones = $requerimiento->getObservaciones();

        $modelo->save();

        return $this->mapearADominio($modelo);
    }

    public function eliminar(int $id): void
    {
        RequerimientoModelo::where('id', $id)->delete();
    }

    private function mapearADominio(RequerimientoModelo $modelo): Requerimiento
    {
        return new Requerimiento(
            $modelo->id,
            $modelo->proyecto_id,
            $modelo->sede_id,
            $modelo->codigo,
            $modelo->titulo,
            $modelo->descripcion,
            TipoRequerimiento::from($modelo->tipo),
            Prioridad::from($modelo->prioridad),
            EstadoRequerimiento::from($modelo->estado),
            $modelo->solicitante,
            $modelo->fecha_solicitud ? clone $modelo->fecha_solicitud : null,
            $modelo->fecha_resolucion ? clone $modelo->fecha_resolucion : null,
            $modelo->observaciones,
            $modelo->created_at ? clone $modelo->created_at : null,
            $modelo->updated_at ? clone $modelo->updated_at : null
        );
    }
}
