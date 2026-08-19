<?php

namespace App\Modulos\Requerimientos\Infraestructura\Modelos;

use App\Modulos\Proyectos\Infraestructura\Modelos\ProyectoModelo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RequerimientoModelo extends Model
{
    protected $table = 'requerimientos';

    protected $fillable = [
        'proyecto_id',
        'sede_id',
        'codigo',
        'titulo',
        'descripcion',
        'tipo',
        'prioridad',
        'estado',
        'solicitante',
        'fecha_solicitud',
        'fecha_resolucion',
        'observaciones',
    ];

    protected $casts = [
        'fecha_solicitud' => 'date',
        'fecha_resolucion' => 'date',
    ];

    public function proyecto(): BelongsTo
    {
        return $this->belongsTo(ProyectoModelo::class, 'proyecto_id');
    }

    public function versiones()
    {
        return $this->belongsToMany(\App\Modulos\Versiones\Infraestructura\Modelos\VersionModelo::class, 'requerimiento_version', 'requerimiento_id', 'version_id')->withTimestamps();
    }
}
