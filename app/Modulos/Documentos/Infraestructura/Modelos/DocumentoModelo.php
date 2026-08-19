<?php

namespace App\Modulos\Documentos\Infraestructura\Modelos;

use App\Modulos\CiclosPrueba\Infraestructura\Modelos\CicloPruebaModelo;
use App\Modulos\Proyectos\Infraestructura\Modelos\ProyectoModelo;
use App\Modulos\Requerimientos\Infraestructura\Modelos\RequerimientoModelo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentoModelo extends Model
{
    protected $table = 'documentos';
    
    // Al parecer la migración no tiene updated_at, solo created_at
    public $timestamps = false; 

    protected $fillable = [
        'proyecto_id',
        'ciclo_prueba_id',
        'requerimiento_id',
        'tipo',
        'nombre',
        'descripcion',
        'ruta',
        'formato',
        'fecha_generacion',
        'created_at'
    ];

    protected $casts = [
        'fecha_generacion' => 'datetime',
    ];

    public function proyecto(): BelongsTo
    {
        return $this->belongsTo(ProyectoModelo::class, 'proyecto_id');
    }

    public function cicloPrueba(): BelongsTo
    {
        return $this->belongsTo(CicloPruebaModelo::class, 'ciclo_prueba_id');
    }

    public function requerimiento(): BelongsTo
    {
        return $this->belongsTo(RequerimientoModelo::class, 'requerimiento_id');
    }
}
