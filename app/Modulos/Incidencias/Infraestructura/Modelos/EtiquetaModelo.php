<?php

namespace App\Modulos\Incidencias\Infraestructura\Modelos;

use App\Modulos\Proyectos\Infraestructura\Modelos\ProyectoModelo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class EtiquetaModelo extends Model
{
    protected $table = 'etiquetas';
    public $timestamps = false; // Solo maneja created_at por defecto, no updated_at en migración

    protected $fillable = [
        'proyecto_id',
        'nombre',
        'created_at'
    ];

    public function proyecto(): BelongsTo
    {
        return $this->belongsTo(ProyectoModelo::class, 'proyecto_id');
    }

    public function incidencias(): BelongsToMany
    {
        return $this->belongsToMany(IncidenciaModelo::class, 'incidencia_etiquetas', 'etiqueta_id', 'incidencia_id');
    }
}
