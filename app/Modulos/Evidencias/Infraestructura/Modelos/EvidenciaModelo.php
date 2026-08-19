<?php

namespace App\Modulos\Evidencias\Infraestructura\Modelos;

use App\Modulos\CiclosPrueba\Infraestructura\Modelos\ActividadCicloModelo;
use App\Modulos\Ejecuciones\Infraestructura\Modelos\EjecucionCasoPruebaModelo;
use App\Modulos\Incidencias\Infraestructura\Modelos\IncidenciaModelo;
use App\Modulos\Proyectos\Infraestructura\Modelos\ProyectoModelo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EvidenciaModelo extends Model
{
    protected $table = 'evidencias';
    
    // Al parecer la migración no tiene updated_at, solo created_at
    public $timestamps = false; 

    protected $fillable = [
        'proyecto_id',
        'incidencia_id',
        'ejecucion_id',
        'actividad_ciclo_id',
        'nombre',
        'nombre_original',
        'ruta',
        'tipo',
        'extension',
        'tamano_bytes',
        'descripcion',
        'created_at'
    ];

    public function proyecto(): BelongsTo
    {
        return $this->belongsTo(ProyectoModelo::class, 'proyecto_id');
    }

    public function incidencia(): BelongsTo
    {
        return $this->belongsTo(IncidenciaModelo::class, 'incidencia_id');
    }

    public function ejecucion(): BelongsTo
    {
        return $this->belongsTo(EjecucionCasoPruebaModelo::class, 'ejecucion_id');
    }

    public function actividadCiclo(): BelongsTo
    {
        return $this->belongsTo(ActividadCicloModelo::class, 'actividad_ciclo_id');
    }
}
