<?php

namespace App\Modulos\Ejecuciones\Infraestructura\Repositorios;

use App\Modulos\Ejecuciones\Dominio\Entidades\EjecucionCasoPrueba;
use App\Modulos\Ejecuciones\Dominio\Enumeraciones\ResultadoEjecucion;
use App\Modulos\Ejecuciones\Dominio\Interfaces\RepositorioEjecucion;
use App\Modulos\Ejecuciones\Infraestructura\Modelos\EjecucionCasoPruebaModelo;

class RepositorioEjecucionEloquent implements RepositorioEjecucion
{
    public function obtenerTodos(?int $cicloPruebaId = null, ?int $casoPruebaId = null, ?string $resultado = null): array
    {
        $query = EjecucionCasoPruebaModelo::query()->orderBy('id', 'desc');

        if ($cicloPruebaId !== null) {
            $query->where('ciclo_prueba_id', $cicloPruebaId);
        }

        if ($casoPruebaId !== null) {
            $query->where('caso_prueba_id', $casoPruebaId);
        }

        if ($resultado !== null) {
            $query->where('resultado', $resultado);
        }

        $modelos = $query->get();

        return $modelos->map(function (EjecucionCasoPruebaModelo $modelo) {
            return $this->mapearADominio($modelo);
        })->toArray();
    }

    public function buscarPorId(int $id): ?EjecucionCasoPrueba
    {
        $modelo = EjecucionCasoPruebaModelo::find($id);

        if (!$modelo) {
            return null;
        }

        return $this->mapearADominio($modelo);
    }

    public function guardar(EjecucionCasoPrueba $ejecucion): EjecucionCasoPrueba
    {
        if ($ejecucion->getId()) {
            $modelo = EjecucionCasoPruebaModelo::find($ejecucion->getId());
        } else {
            $modelo = new EjecucionCasoPruebaModelo();
        }

        $modelo->ciclo_prueba_id = $ejecucion->getCicloPruebaId();
        $modelo->caso_prueba_id = $ejecucion->getCasoPruebaId();
        $modelo->sede_id = $ejecucion->getSedeId();
        $modelo->resultado = $ejecucion->getResultado()->value;
        $modelo->observaciones = $ejecucion->getObservaciones();
        $modelo->fecha_ejecucion = $ejecucion->getFechaEjecucion();
        $modelo->duracion_segundos = $ejecucion->getDuracionSegundos();

        $modelo->save();

        return $this->mapearADominio($modelo);
    }

    public function eliminar(int $id): void
    {
        EjecucionCasoPruebaModelo::where('id', $id)->delete();
    }

    private function mapearADominio(EjecucionCasoPruebaModelo $modelo): EjecucionCasoPrueba
    {
        return new EjecucionCasoPrueba(
            $modelo->id,
            $modelo->ciclo_prueba_id,
            $modelo->caso_prueba_id,
            $modelo->sede_id,
            ResultadoEjecucion::from($modelo->resultado),
            $modelo->observaciones,
            clone $modelo->fecha_ejecucion,
            $modelo->duracion_segundos,
            $modelo->created_at ? clone $modelo->created_at : null,
            $modelo->updated_at ? clone $modelo->updated_at : null
        );
    }
}
