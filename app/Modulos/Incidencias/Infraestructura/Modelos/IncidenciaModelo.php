<?php

namespace App\Modulos\Incidencias\Infraestructura\Modelos;

use App\Modulos\CasosPrueba\Infraestructura\Modelos\CasoPruebaModelo;
use App\Modulos\Ejecuciones\Infraestructura\Modelos\EjecucionCasoPruebaModelo;
use App\Modulos\Proyectos\Infraestructura\Modelos\ProyectoModelo;
use App\Modulos\Requerimientos\Infraestructura\Modelos\RequerimientoModelo;
use App\Modulos\Sedes\Infraestructura\Modelos\SedeModelo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class IncidenciaModelo extends Model
{
    protected $table = 'incidencias';

    protected $fillable = [
        'proyecto_id',
        'requerimiento_id',
        'caso_prueba_id',
        'ejecucion_id',
        'sede_id',
        'codigo',
        'titulo',
        'descripcion',
        'pasos_reproduccion',
        'resultado_esperado',
        'resultado_obtenido',
        'severidad',
        'prioridad',
        'estado',
        'fecha_reporte',
        'fecha_resolucion',
        'solucion_aplicada',
        'observaciones'
    ];

    protected $casts = [
        'fecha_reporte' => 'datetime',
        'fecha_resolucion' => 'datetime',
    ];

    public function proyecto(): BelongsTo
    {
        return $this->belongsTo(ProyectoModelo::class, 'proyecto_id');
    }

    public function requerimiento(): BelongsTo
    {
        return $this->belongsTo(RequerimientoModelo::class, 'requerimiento_id');
    }

    public function casoPrueba(): BelongsTo
    {
        return $this->belongsTo(CasoPruebaModelo::class, 'caso_prueba_id');
    }

    public function ejecucion(): BelongsTo
    {
        return $this->belongsTo(EjecucionCasoPruebaModelo::class, 'ejecucion_id');
    }

    public function sede(): BelongsTo
    {
        return $this->belongsTo(SedeModelo::class, 'sede_id');
    }

    public function etiquetas(): BelongsToMany
    {
        return $this->belongsToMany(EtiquetaModelo::class, 'incidencia_etiquetas', 'incidencia_id', 'etiqueta_id');
    }
}
