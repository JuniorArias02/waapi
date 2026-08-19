<?php

namespace App\Modulos\Incidencias\Http\Requests;

use App\Modulos\Incidencias\Dominio\Enumeraciones\EstadoIncidencia;
use App\Modulos\Incidencias\Dominio\Enumeraciones\PrioridadIncidencia;
use App\Modulos\Incidencias\Dominio\Enumeraciones\SeveridadIncidencia;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class CrearIncidenciaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'proyecto_id' => 'required|integer|exists:proyectos,id',
            'requerimiento_id' => 'nullable|integer|exists:requerimientos,id',
            'caso_prueba_id' => 'nullable|integer|exists:casos_prueba,id',
            'ejecucion_id' => 'nullable|integer|exists:ejecuciones_caso_prueba,id',
            'sede_id' => 'nullable|integer|exists:sedes,id',
            'codigo' => 'required|string|max:50',
            'titulo' => 'required|string|max:200',
            'descripcion' => 'required|string',
            'pasos_reproduccion' => 'nullable|string',
            'resultado_esperado' => 'nullable|string',
            'resultado_obtenido' => 'nullable|string',
            'severidad' => ['required', new Enum(SeveridadIncidencia::class)],
            'prioridad' => ['required', new Enum(PrioridadIncidencia::class)],
            'estado' => ['nullable', new Enum(EstadoIncidencia::class)], // Por defecto NUEVA
            'fecha_reporte' => 'required|date',
            'fecha_resolucion' => 'nullable|date|after_or_equal:fecha_reporte',
            'solucion_aplicada' => 'nullable|string',
            'observaciones' => 'nullable|string',
            'etiquetas' => 'nullable|array',
            'etiquetas.*' => 'string|max:50'
        ];
    }

    public function messages(): array
    {
        return [
            'proyecto_id.required' => 'El proyecto es obligatorio.',
            'codigo.required' => 'El código de la incidencia es obligatorio.',
            'titulo.required' => 'El título de la incidencia es obligatorio.',
            'descripcion.required' => 'La descripción es obligatoria.',
            'severidad.required' => 'La severidad es obligatoria.',
            'prioridad.required' => 'La prioridad es obligatoria.',
            'fecha_reporte.required' => 'La fecha de reporte es obligatoria.',
        ];
    }
}
