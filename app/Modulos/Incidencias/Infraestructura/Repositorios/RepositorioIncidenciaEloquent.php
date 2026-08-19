<?php

namespace App\Modulos\Incidencias\Infraestructura\Repositorios;

use App\Modulos\Incidencias\Dominio\Entidades\Etiqueta;
use App\Modulos\Incidencias\Dominio\Entidades\Incidencia;
use App\Modulos\Incidencias\Dominio\Enumeraciones\EstadoIncidencia;
use App\Modulos\Incidencias\Dominio\Enumeraciones\PrioridadIncidencia;
use App\Modulos\Incidencias\Dominio\Enumeraciones\SeveridadIncidencia;
use App\Modulos\Incidencias\Dominio\Interfaces\RepositorioIncidencia;
use App\Modulos\Incidencias\Infraestructura\Modelos\EtiquetaModelo;
use App\Modulos\Incidencias\Infraestructura\Modelos\IncidenciaModelo;
use Illuminate\Support\Facades\DB;

class RepositorioIncidenciaEloquent implements RepositorioIncidencia
{
    public function obtenerTodos(?int $proyectoId = null, ?int $ejecucionId = null, ?string $estado = null): array
    {
        $query = IncidenciaModelo::with('etiquetas')->orderBy('id', 'desc');

        if ($proyectoId !== null) {
            $query->where('proyecto_id', $proyectoId);
        }

        if ($ejecucionId !== null) {
            $query->where('ejecucion_id', $ejecucionId);
        }

        if ($estado !== null) {
            $query->where('estado', $estado);
        }

        $modelos = $query->get();

        return $modelos->map(function (IncidenciaModelo $modelo) {
            return $this->mapearADominio($modelo);
        })->toArray();
    }

    public function buscarPorId(int $id): ?Incidencia
    {
        $modelo = IncidenciaModelo::with('etiquetas')->find($id);

        if (!$modelo) {
            return null;
        }

        return $this->mapearADominio($modelo);
    }

    public function guardar(Incidencia $incidencia, array $nombresEtiquetas): Incidencia
    {
        return DB::transaction(function () use ($incidencia, $nombresEtiquetas) {
            if ($incidencia->getId()) {
                $modelo = IncidenciaModelo::find($incidencia->getId());
            } else {
                $modelo = new IncidenciaModelo();
            }

            $modelo->proyecto_id = $incidencia->getProyectoId();
            $modelo->requerimiento_id = $incidencia->getRequerimientoId();
            $modelo->caso_prueba_id = $incidencia->getCasoPruebaId();
            $modelo->ejecucion_id = $incidencia->getEjecucionId();
            $modelo->sede_id = $incidencia->getSedeId();
            $modelo->codigo = $incidencia->getCodigo();
            $modelo->titulo = $incidencia->getTitulo();
            $modelo->descripcion = $incidencia->getDescripcion();
            $modelo->pasos_reproduccion = $incidencia->getPasosReproduccion();
            $modelo->resultado_esperado = $incidencia->getResultadoEsperado();
            $modelo->resultado_obtenido = $incidencia->getResultadoObtenido();
            $modelo->severidad = $incidencia->getSeveridad()->value;
            $modelo->prioridad = $incidencia->getPrioridad()->value;
            $modelo->estado = $incidencia->getEstado()->value;
            $modelo->fecha_reporte = $incidencia->getFechaReporte();
            $modelo->fecha_resolucion = $incidencia->getFechaResolucion();
            $modelo->solucion_aplicada = $incidencia->getSolucionAplicada();
            $modelo->observaciones = $incidencia->getObservaciones();

            $modelo->save();

            // Sincronizar etiquetas
            $etiquetasIds = [];
            foreach ($nombresEtiquetas as $nombreEtiqueta) {
                // Buscamos o creamos la etiqueta para este proyecto
                $etiqueta = EtiquetaModelo::firstOrCreate(
                    [
                        'proyecto_id' => $modelo->proyecto_id,
                        'nombre' => $nombreEtiqueta
                    ],
                    [
                        'created_at' => now()
                    ]
                );
                $etiquetasIds[] = $etiqueta->id;
            }

            // sync() actualiza la tabla pivote incidencia_etiquetas
            $modelo->etiquetas()->sync($etiquetasIds);

            $modelo->load('etiquetas');

            return $this->mapearADominio($modelo);
        });
    }

    public function eliminar(int $id): void
    {
        IncidenciaModelo::where('id', $id)->delete();
    }

    public function existeCodigoEnProyecto(string $codigo, int $proyectoId, ?int $excluirId = null): bool
    {
        $query = IncidenciaModelo::where('codigo', $codigo)
            ->where('proyecto_id', $proyectoId);

        if ($excluirId !== null) {
            $query->where('id', '!=', $excluirId);
        }

        return $query->exists();
    }

    private function mapearADominio(IncidenciaModelo $modelo): Incidencia
    {
        $etiquetas = $modelo->etiquetas->map(function (EtiquetaModelo $etiquetaModelo) {
            return new Etiqueta(
                $etiquetaModelo->id,
                $etiquetaModelo->proyecto_id,
                $etiquetaModelo->nombre
            );
        })->toArray();

        return new Incidencia(
            $modelo->id,
            $modelo->proyecto_id,
            $modelo->requerimiento_id,
            $modelo->caso_prueba_id,
            $modelo->ejecucion_id,
            $modelo->sede_id,
            $modelo->codigo,
            $modelo->titulo,
            $modelo->descripcion,
            $modelo->pasos_reproduccion,
            $modelo->resultado_esperado,
            $modelo->resultado_obtenido,
            SeveridadIncidencia::from($modelo->severidad),
            PrioridadIncidencia::from($modelo->prioridad),
            EstadoIncidencia::from($modelo->estado),
            clone $modelo->fecha_reporte,
            $modelo->fecha_resolucion ? clone $modelo->fecha_resolucion : null,
            $modelo->solucion_aplicada,
            $modelo->observaciones,
            $etiquetas,
            $modelo->created_at ? clone $modelo->created_at : null,
            $modelo->updated_at ? clone $modelo->updated_at : null
        );
    }
}
