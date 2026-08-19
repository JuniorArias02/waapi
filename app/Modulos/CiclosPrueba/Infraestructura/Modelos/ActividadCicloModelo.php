<?php

namespace App\Modulos\CiclosPrueba\Infraestructura\Modelos;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActividadCicloModelo extends Model
{
    protected $table = 'actividades_ciclo';

    protected $fillable = [
        'ciclo_prueba_id',
        'orden',
        'titulo',
        'descripcion',
        'tipo',
        'resultado',
        'fecha_inicio',
        'fecha_fin',
        'observaciones'
    ];

    protected $casts = [
        'fecha_inicio' => 'datetime',
        'fecha_fin' => 'datetime',
    ];

    public function cicloPrueba(): BelongsTo
    {
        return $this->belongsTo(CicloPruebaModelo::class, 'ciclo_prueba_id');
    }
}
