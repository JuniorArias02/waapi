<?php

namespace App\Modulos\Documentos\Aplicacion\CasosDeUso;

use App\Modulos\Documentos\Aplicacion\DTO\SubirDocumentoDTO;
use App\Modulos\Documentos\Dominio\Entidades\Documento;
use App\Modulos\Documentos\Dominio\Interfaces\RepositorioDocumento;
use App\Modulos\Documentos\Dominio\Interfaces\ServicioAlmacenamientoDocumento;
use DateTime;

class SubirDocumento
{
    private RepositorioDocumento $repositorio;
    private ServicioAlmacenamientoDocumento $almacenamiento;

    public function __construct(RepositorioDocumento $repositorio, ServicioAlmacenamientoDocumento $almacenamiento)
    {
        $this->repositorio = $repositorio;
        $this->almacenamiento = $almacenamiento;
    }

    public function ejecutar(SubirDocumentoDTO $dto): Documento
    {
        $archivo = $dto->getArchivo();
        
        $nombreOriginal = $archivo->getClientOriginalName();
        $extension = strtolower($archivo->getClientOriginalExtension());

        // Generar un nombre único para evitar colisiones
        $nombreGenerado = uniqid('doc_') . '.' . $extension;
        
        // Directorio base
        $directorio = 'proyectos/' . $dto->getProyectoId() . '/documentos';

        $rutaGuardada = $this->almacenamiento->guardarArchivo($archivo, $directorio);

        $documento = new Documento(
            null,
            $dto->getProyectoId(),
            $dto->getCicloPruebaId(),
            $dto->getRequerimientoId(),
            $dto->getTipo(),
            $nombreOriginal, // guardamos el nombre original como referencia
            $dto->getDescripcion(),
            $rutaGuardada,
            $extension,
            new DateTime(), // fecha_generacion actual
            null
        );

        return $this->repositorio->guardar($documento);
    }
}
