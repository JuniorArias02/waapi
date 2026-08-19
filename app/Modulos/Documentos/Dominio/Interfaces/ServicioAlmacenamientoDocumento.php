<?php

namespace App\Modulos\Documentos\Dominio\Interfaces;

interface ServicioAlmacenamientoDocumento
{
    /**
     * Guarda el archivo y retorna la ruta generada.
     * 
     * @param mixed $archivo
     * @param string $directorio
     * @return string Ruta del archivo guardado
     */
    public function guardarArchivo($archivo, string $directorio): string;

    /**
     * Elimina el archivo dada su ruta.
     * 
     * @param string $ruta
     * @return bool
     */
    public function eliminarArchivo(string $ruta): bool;
}
