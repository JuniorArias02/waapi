<?php

namespace App\Modulos\Empresas\Infraestructura\Modelos;

use Illuminate\Database\Eloquent\Model;

class EmpresaModelo extends Model
{
    protected $table = 'empresas';

    protected $fillable = [
        'nombre',
        'identificacion',
        'contacto',
        'email',
        'telefono',
        'observaciones',
        'activo',
    ];

    protected $casts = [
        'activo' => 'boolean',
    ];
}
