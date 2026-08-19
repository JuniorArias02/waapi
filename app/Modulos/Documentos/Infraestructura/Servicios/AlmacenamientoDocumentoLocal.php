<?php

namespace App\Modulos\Documentos\Infraestructura\Servicios;

use App\Modulos\Documentos\Dominio\Interfaces\ServicioAlmacenamientoDocumento;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

class AlmacenamientoDocumentoLocal implements ServicioAlmacenamientoDocumento
{
    private string $disco;

    public function __construct(string $disco = 'public')
    {
        $this->disco = $disco;
    }

    public function guardarArchivo($archivo, string $directorio): string
    {
        if (!$archivo instanceof UploadedFile) {
            throw new \InvalidArgumentException("El archivo debe ser una instancia de UploadedFile");
        }

        // Guarda el archivo en el disco y devuelve la ruta
        return $archivo->store($directorio, $this->disco);
    }

    public function eliminarArchivo(string $ruta): bool
    {
        if (Storage::disk($this->disco)->exists($ruta)) {
            return Storage::disk($this->disco)->delete($ruta);
        }
        return false;
    }
}
