<?php

namespace App\Modulos\Documentos\Infraestructura\Repositorios;

use App\Modulos\Documentos\Dominio\Entidades\Documento;
use App\Modulos\Documentos\Dominio\Enumeraciones\TipoDocumento;
use App\Modulos\Documentos\Dominio\Interfaces\RepositorioDocumento;
use App\Modulos\Documentos\Infraestructura\Modelos\DocumentoModelo;

class RepositorioDocumentoEloquent implements RepositorioDocumento
{
    public function obtenerTodos(
        ?int $proyectoId = null,
        ?int $cicloPruebaId = null,
        ?int $requerimientoId = null
    ): array {
        $query = DocumentoModelo::query()->orderBy('id', 'desc');

        if ($proyectoId !== null) {
            $query->where('proyecto_id', $proyectoId);
        }

        if ($cicloPruebaId !== null) {
            $query->where('ciclo_prueba_id', $cicloPruebaId);
        }

        if ($requerimientoId !== null) {
            $query->where('requerimiento_id', $requerimientoId);
        }

        $modelos = $query->get();

        return $modelos->map(function (DocumentoModelo $modelo) {
            return $this->mapearADominio($modelo);
        })->toArray();
    }

    public function buscarPorId(int $id): ?Documento
    {
        $modelo = DocumentoModelo::find($id);

        if (!$modelo) {
            return null;
        }

        return $this->mapearADominio($modelo);
    }

    public function guardar(Documento $documento): Documento
    {
        if ($documento->getId()) {
            $modelo = DocumentoModelo::find($documento->getId());
        } else {
            $modelo = new DocumentoModelo();
            $modelo->created_at = now();
        }

        $modelo->proyecto_id = $documento->getProyectoId();
        $modelo->ciclo_prueba_id = $documento->getCicloPruebaId();
        $modelo->requerimiento_id = $documento->getRequerimientoId();
        $modelo->tipo = $documento->getTipo()->value;
        $modelo->nombre = $documento->getNombre();
        $modelo->descripcion = $documento->getDescripcion();
        $modelo->ruta = $documento->getRuta();
        $modelo->formato = $documento->getFormato();
        $modelo->fecha_generacion = $documento->getFechaGeneracion();

        $modelo->save();

        return $this->mapearADominio($modelo);
    }

    public function eliminar(int $id): void
    {
        DocumentoModelo::where('id', $id)->delete();
    }

    private function mapearADominio(DocumentoModelo $modelo): Documento
    {
        return new Documento(
            $modelo->id,
            $modelo->proyecto_id,
            $modelo->ciclo_prueba_id,
            $modelo->requerimiento_id,
            TipoDocumento::from($modelo->tipo),
            $modelo->nombre,
            $modelo->descripcion,
            $modelo->ruta,
            $modelo->formato,
            clone $modelo->fecha_generacion,
            $modelo->created_at ? clone $modelo->created_at : null
        );
    }
}
