<?php

namespace App\Modulos\Ejecuciones\Infraestructura\Modelos;

use App\Modulos\CasosPrueba\Infraestructura\Modelos\CasoPruebaModelo;
use App\Modulos\CiclosPrueba\Infraestructura\Modelos\CicloPruebaModelo;
use App\Modulos\Sedes\Infraestructura\Modelos\SedeModelo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EjecucionCasoPruebaModelo extends Model
{
    protected $table = 'ejecuciones_caso_prueba';

    protected $fillable = [
        'ciclo_prueba_id',
        'caso_prueba_id',
        'sede_id',
        'resultado',
        'observaciones',
        'fecha_ejecucion',
        'duracion_segundos'
    ];

    protected $casts = [
        'fecha_ejecucion' => 'datetime',
    ];

    public function cicloPrueba(): BelongsTo
    {
        return $this->belongsTo(CicloPruebaModelo::class, 'ciclo_prueba_id');
    }

    public function casoPrueba(): BelongsTo
    {
        return $this->belongsTo(CasoPruebaModelo::class, 'caso_prueba_id');
    }

    public function sede(): BelongsTo
    {
        return $this->belongsTo(SedeModelo::class, 'sede_id');
    }
}
