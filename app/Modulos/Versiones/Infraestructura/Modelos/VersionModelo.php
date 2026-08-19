<?php

namespace App\Modulos\Versiones\Infraestructura\Modelos;

use App\Modulos\Proyectos\Infraestructura\Modelos\ProyectoModelo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VersionModelo extends Model
{
    protected $table = 'versiones';

    protected $fillable = [
        'proyecto_id',
        'nombre',
        'version',
        'descripcion',
        'fecha_lanzamiento',
        'estado',
        'observaciones',
    ];

    protected $casts = [
        'fecha_lanzamiento' => 'date',
    ];

    public function proyecto(): BelongsTo
    {
        return $this->belongsTo(ProyectoModelo::class, 'proyecto_id');
    }

    public function requerimientos()
    {
        return $this->belongsToMany(\App\Modulos\Requerimientos\Infraestructura\Modelos\RequerimientoModelo::class, 'requerimiento_version', 'version_id', 'requerimiento_id')->withTimestamps();
    }
}
