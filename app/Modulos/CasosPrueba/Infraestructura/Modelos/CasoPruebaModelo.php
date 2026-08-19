<?php

namespace App\Modulos\CasosPrueba\Infraestructura\Modelos;

use App\Modulos\Proyectos\Infraestructura\Modelos\ProyectoModelo;
use App\Modulos\Requerimientos\Infraestructura\Modelos\RequerimientoModelo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CasoPruebaModelo extends Model
{
    protected $table = 'casos_prueba';

    protected $fillable = [
        'proyecto_id',
        'requerimiento_id',
        'codigo',
        'titulo',
        'descripcion',
        'precondiciones',
        'resultado_esperado',
        'prioridad',
        'tipo',
        'estado',
    ];

    public function proyecto(): BelongsTo
    {
        return $this->belongsTo(ProyectoModelo::class, 'proyecto_id');
    }

    public function requerimiento(): BelongsTo
    {
        return $this->belongsTo(RequerimientoModelo::class, 'requerimiento_id');
    }

    public function pasos(): HasMany
    {
        return $this->hasMany(PasoCasoPruebaModelo::class, 'caso_prueba_id')->orderBy('orden');
    }

    public function ejecuciones(): HasMany
    {
        return $this->hasMany(\App\Modulos\Ejecuciones\Infraestructura\Modelos\EjecucionCasoPruebaModelo::class, 'caso_prueba_id');
    }
}
