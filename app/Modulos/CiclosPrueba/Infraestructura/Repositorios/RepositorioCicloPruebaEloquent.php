<?php

namespace App\Modulos\CiclosPrueba\Infraestructura\Repositorios;

use App\Modulos\CiclosPrueba\Dominio\Entidades\ActividadCiclo;
use App\Modulos\CiclosPrueba\Dominio\Entidades\CicloPrueba;
use App\Modulos\CiclosPrueba\Dominio\Enumeraciones\EstadoCicloPrueba;
use App\Modulos\CiclosPrueba\Dominio\Enumeraciones\ResultadoActividadCiclo;
use App\Modulos\CiclosPrueba\Dominio\Enumeraciones\TipoActividadCiclo;
use App\Modulos\CiclosPrueba\Dominio\Enumeraciones\TipoCicloPrueba;
use App\Modulos\CiclosPrueba\Dominio\Interfaces\RepositorioCicloPrueba;
use App\Modulos\CiclosPrueba\Infraestructura\Modelos\ActividadCicloModelo;
use App\Modulos\CiclosPrueba\Infraestructura\Modelos\CicloPruebaModelo;
use Illuminate\Support\Facades\DB;

class RepositorioCicloPruebaEloquent implements RepositorioCicloPrueba
{
    public function obtenerTodos(?int $proyectoId = null, ?int $versionId = null): array
    {
        $query = CicloPruebaModelo::with('actividades')->orderBy('id', 'desc');

        if ($proyectoId !== null) {
            $query->where('proyecto_id', $proyectoId);
        }

        if ($versionId !== null) {
            $query->where('version_id', $versionId);
        }

        $modelos = $query->get();
        
        return $modelos->map(function (CicloPruebaModelo $modelo) {
            return $this->mapearADominio($modelo);
        })->toArray();
    }

    public function buscarPorId(int $id): ?CicloPrueba
    {
        $modelo = CicloPruebaModelo::with('actividades')->find($id);

        if (!$modelo) {
            return null;
        }

        return $this->mapearADominio($modelo);
    }

    public function guardar(CicloPrueba $cicloPrueba): CicloPrueba
    {
        return DB::transaction(function () use ($cicloPrueba) {
            if ($cicloPrueba->getId()) {
                $modelo = CicloPruebaModelo::find($cicloPrueba->getId());
            } else {
                $modelo = new CicloPruebaModelo();
            }

            $modelo->proyecto_id = $cicloPrueba->getProyectoId();
            $modelo->version_id = $cicloPrueba->getVersionId();
            $modelo->nombre = $cicloPrueba->getNombre();
            $modelo->descripcion = $cicloPrueba->getDescripcion();
            $modelo->tipo = $cicloPrueba->getTipo()?->value;
            $modelo->estado = $cicloPrueba->getEstado()->value;
            $modelo->fecha_inicio = $cicloPrueba->getFechaInicio();
            $modelo->fecha_fin = $cicloPrueba->getFechaFin();
            $modelo->objetivo = $cicloPrueba->getObjetivo();
            $modelo->alcance = $cicloPrueba->getAlcance();
            $modelo->conclusion = $cicloPrueba->getConclusion();
            $modelo->observaciones = $cicloPrueba->getObservaciones();

            $modelo->save();

            // Sincronizar Actividades: Reemplazo total para preservar consistencia del agregado
            $modelo->actividades()->delete();
            
            foreach ($cicloPrueba->getActividades() as $actividad) {
                $actModelo = new ActividadCicloModelo();
                $actModelo->ciclo_prueba_id = $modelo->id;
                $actModelo->orden = $actividad->getOrden();
                $actModelo->titulo = $actividad->getTitulo();
                $actModelo->descripcion = $actividad->getDescripcion();
                $actModelo->tipo = $actividad->getTipo()?->value;
                $actModelo->resultado = $actividad->getResultado()?->value;
                $actModelo->fecha_inicio = $actividad->getFechaInicio();
                $actModelo->fecha_fin = $actividad->getFechaFin();
                $actModelo->observaciones = $actividad->getObservaciones();
                
                $actModelo->save();
            }

            $modelo->load('actividades');

            return $this->mapearADominio($modelo);
        });
    }

    public function eliminar(int $id): void
    {
        CicloPruebaModelo::where('id', $id)->delete();
    }

    private function mapearADominio(CicloPruebaModelo $modelo): CicloPrueba
    {
        $actividades = $modelo->actividades->map(function (ActividadCicloModelo $actModelo) {
            return new ActividadCiclo(
                $actModelo->id,
                $actModelo->ciclo_prueba_id,
                $actModelo->orden,
                $actModelo->titulo,
                $actModelo->descripcion,
                $actModelo->tipo ? TipoActividadCiclo::from($actModelo->tipo) : null,
                $actModelo->resultado ? ResultadoActividadCiclo::from($actModelo->resultado) : null,
                $actModelo->fecha_inicio ? clone $actModelo->fecha_inicio : null,
                $actModelo->fecha_fin ? clone $actModelo->fecha_fin : null,
                $actModelo->observaciones
            );
        })->toArray();

        return new CicloPrueba(
            $modelo->id,
            $modelo->proyecto_id,
            $modelo->version_id,
            $modelo->nombre,
            $modelo->descripcion,
            $modelo->tipo ? TipoCicloPrueba::from($modelo->tipo) : null,
            EstadoCicloPrueba::from($modelo->estado),
            $modelo->fecha_inicio ? clone $modelo->fecha_inicio : null,
            $modelo->fecha_fin ? clone $modelo->fecha_fin : null,
            $modelo->objetivo,
            $modelo->alcance,
            $modelo->conclusion,
            $modelo->observaciones,
            $actividades,
            $modelo->created_at ? clone $modelo->created_at : null,
            $modelo->updated_at ? clone $modelo->updated_at : null
        );
    }
}
