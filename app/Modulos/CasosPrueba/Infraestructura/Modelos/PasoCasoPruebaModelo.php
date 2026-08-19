<?php

namespace App\Modulos\CasosPrueba\Infraestructura\Modelos;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PasoCasoPruebaModelo extends Model
{
    protected $table = 'pasos_caso_prueba';
    public $timestamps = false; // Solo usa created_at

    protected $fillable = [
        'caso_prueba_id',
        'orden',
        'descripcion',
        'resultado_esperado',
        'created_at'
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function casoPrueba(): BelongsTo
    {
        return $this->belongsTo(CasoPruebaModelo::class, 'caso_prueba_id');
    }
}
