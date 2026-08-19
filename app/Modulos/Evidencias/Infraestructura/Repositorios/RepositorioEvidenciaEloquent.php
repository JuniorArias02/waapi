<?php

namespace App\Modulos\Evidencias\Infraestructura\Repositorios;

use App\Modulos\Evidencias\Dominio\Entidades\Evidencia;
use App\Modulos\Evidencias\Dominio\Interfaces\RepositorioEvidencia;
use App\Modulos\Evidencias\Infraestructura\Modelos\EvidenciaModelo;

class RepositorioEvidenciaEloquent implements RepositorioEvidencia
{
    public function obtenerTodos(
        ?int $proyectoId = null,
        ?int $incidenciaId = null,
        ?int $ejecucionId = null,
        ?int $actividadCicloId = null
    ): array {
        $query = EvidenciaModelo::query()->orderBy('id', 'desc');

        if ($proyectoId !== null) {
            $query->where('proyecto_id', $proyectoId);
        }

        if ($incidenciaId !== null) {
            $query->where('incidencia_id', $incidenciaId);
        }

        if ($ejecucionId !== null) {
            $query->where('ejecucion_id', $ejecucionId);
        }

        if ($actividadCicloId !== null) {
            $query->where('actividad_ciclo_id', $actividadCicloId);
        }

        $modelos = $query->get();

        return $modelos->map(function (EvidenciaModelo $modelo) {
            return $this->mapearADominio($modelo);
        })->toArray();
    }

    public function buscarPorId(int $id): ?Evidencia
    {
        $modelo = EvidenciaModelo::find($id);

        if (!$modelo) {
            return null;
        }

        return $this->mapearADominio($modelo);
    }

    public function guardar(Evidencia $evidencia): Evidencia
    {
        if ($evidencia->getId()) {
            $modelo = EvidenciaModelo::find($evidencia->getId());
        } else {
            $modelo = new EvidenciaModelo();
            $modelo->created_at = now();
        }

        $modelo->proyecto_id = $evidencia->getProyectoId();
        $modelo->incidencia_id = $evidencia->getIncidenciaId();
        $modelo->ejecucion_id = $evidencia->getEjecucionId();
        $modelo->actividad_ciclo_id = $evidencia->getActividadCicloId();
        $modelo->nombre = $evidencia->getNombre();
        $modelo->nombre_original = $evidencia->getNombreOriginal();
        $modelo->ruta = $evidencia->getRuta();
        $modelo->tipo = $evidencia->getTipo();
        $modelo->extension = $evidencia->getExtension();
        $modelo->tamano_bytes = $evidencia->getTamanoBytes();
        $modelo->descripcion = $evidencia->getDescripcion();

        $modelo->save();

        return $this->mapearADominio($modelo);
    }

    public function eliminar(int $id): void
    {
        EvidenciaModelo::where('id', $id)->delete();
    }

    private function mapearADominio(EvidenciaModelo $modelo): Evidencia
    {
        return new Evidencia(
            $modelo->id,
            $modelo->proyecto_id,
            $modelo->incidencia_id,
            $modelo->ejecucion_id,
            $modelo->actividad_ciclo_id,
            $modelo->nombre,
            $modelo->nombre_original,
            $modelo->ruta,
            $modelo->tipo,
            $modelo->extension,
            $modelo->tamano_bytes,
            $modelo->descripcion,
            $modelo->created_at ? clone $modelo->created_at : null
        );
    }
}
