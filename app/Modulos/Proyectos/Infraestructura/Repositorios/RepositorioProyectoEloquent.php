<?php

namespace App\Modulos\Proyectos\Infraestructura\Repositorios;

use App\Modulos\Proyectos\Dominio\Entidades\Proyecto;
use App\Modulos\Proyectos\Dominio\Enumeraciones\EstadoProyecto;
use App\Modulos\Proyectos\Dominio\Interfaces\RepositorioProyecto;
use App\Modulos\Proyectos\Infraestructura\Modelos\ProyectoModelo;

class RepositorioProyectoEloquent implements RepositorioProyecto
{
    public function obtenerTodos(array $filtros = []): array
    {
        $query = ProyectoModelo::with('empresa')->orderBy('id', 'desc');

        if (!empty($filtros['empresa_id'])) {
            $query->where('empresa_id', $filtros['empresa_id']);
        }

        if (!empty($filtros['nombre'])) {
            $query->where('nombre', 'like', '%' . $filtros['nombre'] . '%');
        }

        if (!empty($filtros['nombre_empresa'])) {
            $query->whereHas('empresa', function ($q) use ($filtros) {
                $q->where('nombre', 'like', '%' . $filtros['nombre_empresa'] . '%');
            });
        }

        if (!empty($filtros['estado'])) {
            $query->where('estado', $filtros['estado']);
        }

        $modelos = $query->get();
        
        return $modelos->map(function (ProyectoModelo $modelo) {
            return $this->mapearADominio($modelo);
        })->toArray();
    }

    public function buscarPorId(int $id): ?Proyecto
    {
        $modelo = ProyectoModelo::find($id);

        if (!$modelo) {
            return null;
        }

        return $this->mapearADominio($modelo);
    }

    public function existeCodigoEnEmpresa(int $empresaId, string $codigo, ?int $excluirProyectoId = null): bool
    {
        $query = ProyectoModelo::where('empresa_id', $empresaId)
            ->where('codigo', $codigo);

        if ($excluirProyectoId !== null) {
            $query->where('id', '!=', $excluirProyectoId);
        }

        return $query->exists();
    }

    public function guardar(Proyecto $proyecto): Proyecto
    {
        if ($proyecto->getId()) {
            $modelo = ProyectoModelo::find($proyecto->getId());
        } else {
            $modelo = new ProyectoModelo();
        }

        $modelo->empresa_id = $proyecto->getEmpresaId();
        $modelo->nombre = $proyecto->getNombre();
        $modelo->codigo = $proyecto->getCodigo();
        $modelo->descripcion = $proyecto->getDescripcion();
        $modelo->tipo = $proyecto->getTipo();
        $modelo->estado = $proyecto->getEstado()->value;
        $modelo->fecha_inicio = $proyecto->getFechaInicio();
        $modelo->fecha_fin = $proyecto->getFechaFin();
        $modelo->observaciones = $proyecto->getObservaciones();

        $modelo->save();

        return $this->mapearADominio($modelo);
    }

    public function eliminar(int $id): void
    {
        ProyectoModelo::where('id', $id)->delete();
    }

    private function mapearADominio(ProyectoModelo $modelo): Proyecto
    {
        $proyecto = new Proyecto(
            $modelo->id,
            $modelo->empresa_id,
            $modelo->nombre,
            $modelo->codigo,
            $modelo->descripcion,
            $modelo->tipo,
            EstadoProyecto::from($modelo->estado),
            $modelo->fecha_inicio ? clone $modelo->fecha_inicio : null,
            $modelo->fecha_fin ? clone $modelo->fecha_fin : null,
            $modelo->observaciones,
            $modelo->created_at ? clone $modelo->created_at : null,
            $modelo->updated_at ? clone $modelo->updated_at : null
        );

        if ($modelo->relationLoaded('empresa') && $modelo->empresa) {
            $empresaModelo = $modelo->empresa;
            $empresa = new \App\Modulos\Empresas\Dominio\Entidades\Empresa(
                $empresaModelo->id,
                $empresaModelo->nombre,
                $empresaModelo->identificacion ?? null,
                $empresaModelo->contacto ?? null,
                $empresaModelo->email ?? null,
                $empresaModelo->telefono ?? null,
                $empresaModelo->observaciones ?? null,
                $empresaModelo->activo ?? true,
                $empresaModelo->created_at ? clone $empresaModelo->created_at : null,
                $empresaModelo->updated_at ? clone $empresaModelo->updated_at : null
            );
            $proyecto->setEmpresa($empresa);
        }

        return $proyecto;
    }
}
