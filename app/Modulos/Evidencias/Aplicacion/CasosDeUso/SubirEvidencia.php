<?php

namespace App\Modulos\Evidencias\Aplicacion\CasosDeUso;

use App\Modulos\Evidencias\Aplicacion\DTO\SubirEvidenciaDTO;
use App\Modulos\Evidencias\Dominio\Entidades\Evidencia;
use App\Modulos\Evidencias\Dominio\Interfaces\RepositorioEvidencia;
use App\Modulos\Evidencias\Dominio\Interfaces\ServicioAlmacenamiento;

class SubirEvidencia
{
    private RepositorioEvidencia $repositorio;
    private ServicioAlmacenamiento $almacenamiento;

    public function __construct(RepositorioEvidencia $repositorio, ServicioAlmacenamiento $almacenamiento)
    {
        $this->repositorio = $repositorio;
        $this->almacenamiento = $almacenamiento;
    }

    public function ejecutar(SubirEvidenciaDTO $dto): Evidencia
    {
        $archivo = $dto->getArchivo();
        
        $nombreOriginal = $archivo->getClientOriginalName();
        $extension = strtolower($archivo->getClientOriginalExtension());
        $tipo = $archivo->getMimeType();
        $tamanoBytes = $archivo->getSize();

        // Generar un nombre único para evitar colisiones
        $nombreGenerado = uniqid('evidencia_') . '.' . $extension;
        
        // Directorio base según el proyecto
        $directorio = 'proyectos/' . $dto->getProyectoId() . '/evidencias';

        $rutaGuardada = $this->almacenamiento->guardarArchivo($archivo, $directorio);

        $evidencia = new Evidencia(
            null,
            $dto->getProyectoId(),
            $dto->getIncidenciaId(),
            $dto->getEjecucionId(),
            $dto->getActividadCicloId(),
            $nombreGenerado,
            $nombreOriginal,
            $rutaGuardada,
            $tipo,
            $extension,
            $tamanoBytes,
            $dto->getDescripcion()
        );

        return $this->repositorio->guardar($evidencia);
    }
}
