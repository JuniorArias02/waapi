<?php

namespace App\Modulos\Incidencias\Http\Requests;

use App\Modulos\Incidencias\Dominio\Enumeraciones\EstadoIncidencia;
use App\Modulos\Incidencias\Dominio\Enumeraciones\PrioridadIncidencia;
use App\Modulos\Incidencias\Dominio\Enumeraciones\SeveridadIncidencia;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class ActualizarIncidenciaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'titulo' => 'required|string|max:200',
            'descripcion' => 'required|string',
            'pasos_reproduccion' => 'nullable|string',
            'resultado_esperado' => 'nullable|string',
            'resultado_obtenido' => 'nullable|string',
            'severidad' => ['required', new Enum(SeveridadIncidencia::class)],
            'prioridad' => ['required', new Enum(PrioridadIncidencia::class)],
            'estado' => ['required', new Enum(EstadoIncidencia::class)],
            'fecha_resolucion' => 'nullable|date',
            'solucion_aplicada' => 'nullable|string',
            'observaciones' => 'nullable|string',
            'etiquetas' => 'nullable|array',
            'etiquetas.*' => 'string|max:50'
        ];
    }

    public function messages(): array
    {
        return [
            'titulo.required' => 'El título de la incidencia es obligatorio.',
            'descripcion.required' => 'La descripción es obligatoria.',
            'severidad.required' => 'La severidad es obligatoria.',
            'prioridad.required' => 'La prioridad es obligatoria.',
            'estado.required' => 'El estado es obligatorio.',
        ];
    }
}
