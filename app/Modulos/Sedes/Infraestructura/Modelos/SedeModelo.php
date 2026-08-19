<?php

namespace App\Modulos\Sedes\Infraestructura\Modelos;

use App\Modulos\Proyectos\Infraestructura\Modelos\ProyectoModelo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SedeModelo extends Model
{
    protected $table = 'sedes';

    protected $fillable = [
        'proyecto_id',
        'nombre',
        'codigo',
        'direccion',
        'ciudad',
        'departamento',
        'contacto',
        'telefono',
        'observaciones',
        'activo',
    ];

    protected $casts = [
        'activo' => 'boolean',
    ];

    public function proyecto(): BelongsTo
    {
        return $this->belongsTo(ProyectoModelo::class, 'proyecto_id');
    }
}
