<?php

namespace App\Modulos\CasosPrueba\Infraestructura\Repositorios;

use App\Modulos\CasosPrueba\Dominio\Entidades\CasoPrueba;
use App\Modulos\CasosPrueba\Dominio\Entidades\PasoCasoPrueba;
use App\Modulos\CasosPrueba\Dominio\Enumeraciones\EstadoCasoPrueba;
use App\Modulos\CasosPrueba\Dominio\Enumeraciones\Prioridad;
use App\Modulos\CasosPrueba\Dominio\Enumeraciones\TipoCasoPrueba;
use App\Modulos\CasosPrueba\Dominio\Interfaces\RepositorioCasoPrueba;
use App\Modulos\CasosPrueba\Infraestructura\Modelos\CasoPruebaModelo;
use App\Modulos\CasosPrueba\Infraestructura\Modelos\PasoCasoPruebaModelo;
use Illuminate\Support\Facades\DB;

class RepositorioCasoPruebaEloquent implements RepositorioCasoPrueba
{
    public function obtenerTodos(?int $proyectoId = null, ?int $requerimientoId = null, ?int $versionId = null): array
    {
        $query = CasoPruebaModelo::with('pasos')->orderBy('id', 'desc');

        if ($proyectoId !== null) {
            $query->where('proyecto_id', $proyectoId);
        }

        if ($requerimientoId !== null) {
            $query->where('requerimiento_id', $requerimientoId);
        }

        if ($versionId !== null) {
            $query->whereHas('ejecuciones', function ($q) use ($versionId) {
                $q->whereHas('ciclo', function ($q2) use ($versionId) {
                    $q2->where('version_id', $versionId);
                });
            });
        }

        $modelos = $query->get();
        
        return $modelos->map(function (CasoPruebaModelo $modelo) {
            return $this->mapearADominio($modelo);
        })->toArray();
    }

    public function buscarPorId(int $id): ?CasoPrueba
    {
        $modelo = CasoPruebaModelo::with('pasos')->find($id);

        if (!$modelo) {
            return null;
        }

        return $this->mapearADominio($modelo);
    }

    public function existeCodigoEnProyecto(int $proyectoId, string $codigo, ?int $excluirCasoPruebaId = null): bool
    {
        $query = CasoPruebaModelo::where('proyecto_id', $proyectoId)
            ->where('codigo', $codigo);

        if ($excluirCasoPruebaId !== null) {
            $query->where('id', '!=', $excluirCasoPruebaId);
        }

        return $query->exists();
    }

    public function guardar(CasoPrueba $casoPrueba): CasoPrueba
    {
        return DB::transaction(function () use ($casoPrueba) {
            if ($casoPrueba->getId()) {
                $modelo = CasoPruebaModelo::find($casoPrueba->getId());
            } else {
                $modelo = new CasoPruebaModelo();
            }

            $modelo->proyecto_id = $casoPrueba->getProyectoId();
            $modelo->requerimiento_id = $casoPrueba->getRequerimientoId();
            $modelo->codigo = $casoPrueba->getCodigo();
            $modelo->titulo = $casoPrueba->getTitulo();
            $modelo->descripcion = $casoPrueba->getDescripcion();
            $modelo->precondiciones = $casoPrueba->getPrecondiciones();
            $modelo->resultado_esperado = $casoPrueba->getResultadoEsperado();
            $modelo->prioridad = $casoPrueba->getPrioridad()?->value;
            $modelo->tipo = $casoPrueba->getTipo()?->value;
            $modelo->estado = $casoPrueba->getEstado()->value;

            $modelo->save();

            // Sincronizar Pasos: Borramos los actuales y recreamos para evitar conflictos de Unique Key de orden
            $modelo->pasos()->delete();
            
            foreach ($casoPrueba->getPasos() as $paso) {
                $pasoModelo = new PasoCasoPruebaModelo();
                $pasoModelo->caso_prueba_id = $modelo->id;
                $pasoModelo->orden = $paso->getOrden();
                $pasoModelo->descripcion = $paso->getDescripcion();
                $pasoModelo->resultado_esperado = $paso->getResultadoEsperado();
                $pasoModelo->created_at = now();
                
                $pasoModelo->save();
            }

            // Recargamos el modelo con los pasos para devolverlo
            $modelo->load('pasos');

            return $this->mapearADominio($modelo);
        });
    }

    public function eliminar(int $id): void
    {
        CasoPruebaModelo::where('id', $id)->delete();
    }

    private function mapearADominio(CasoPruebaModelo $modelo): CasoPrueba
    {
        $pasos = $modelo->pasos->map(function (PasoCasoPruebaModelo $pasoModelo) {
            return new PasoCasoPrueba(
                $pasoModelo->id,
                $pasoModelo->caso_prueba_id,
                $pasoModelo->orden,
                $pasoModelo->descripcion,
                $pasoModelo->resultado_esperado
            );
        })->toArray();

        return new CasoPrueba(
            $modelo->id,
            $modelo->proyecto_id,
            $modelo->requerimiento_id,
            $modelo->codigo,
            $modelo->titulo,
            $modelo->descripcion,
            $modelo->precondiciones,
            $modelo->resultado_esperado,
            $modelo->prioridad ? Prioridad::from($modelo->prioridad) : null,
            $modelo->tipo ? TipoCasoPrueba::from($modelo->tipo) : null,
            EstadoCasoPrueba::from($modelo->estado),
            $pasos,
            $modelo->created_at ? clone $modelo->created_at : null,
            $modelo->updated_at ? clone $modelo->updated_at : null
        );
    }
}
