<?php

namespace App\Modulos\Proyectos\Infraestructura\Modelos;

use App\Modulos\Empresas\Infraestructura\Modelos\EmpresaModelo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProyectoModelo extends Model
{
    protected $table = 'proyectos';

    protected $fillable = [
        'empresa_id',
        'nombre',
        'codigo',
        'descripcion',
        'tipo',
        'estado',
        'fecha_inicio',
        'fecha_fin',
        'observaciones',
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
    ];

    public function empresa(): BelongsTo
    {
        return $this->belongsTo(EmpresaModelo::class, 'empresa_id');
    }
}
