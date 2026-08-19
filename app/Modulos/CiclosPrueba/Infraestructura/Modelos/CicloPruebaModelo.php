<?php

namespace App\Modulos\CiclosPrueba\Infraestructura\Modelos;

use App\Modulos\Proyectos\Infraestructura\Modelos\ProyectoModelo;
use App\Modulos\Versiones\Infraestructura\Modelos\VersionModelo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CicloPruebaModelo extends Model
{
    protected $table = 'ciclos_prueba';

    protected $fillable = [
        'proyecto_id',
        'version_id',
        'nombre',
        'descripcion',
        'tipo',
        'estado',
        'fecha_inicio',
        'fecha_fin',
        'objetivo',
        'alcance',
        'conclusion',
        'observaciones'
    ];

    protected $casts = [
        'fecha_inicio' => 'datetime',
        'fecha_fin' => 'datetime',
    ];

    public function proyecto(): BelongsTo
    {
        return $this->belongsTo(ProyectoModelo::class, 'proyecto_id');
    }

    public function version(): BelongsTo
    {
        return $this->belongsTo(VersionModelo::class, 'version_id');
    }

    public function actividades(): HasMany
    {
        return $this->hasMany(ActividadCicloModelo::class, 'ciclo_prueba_id')->orderBy('orden');
    }
}
