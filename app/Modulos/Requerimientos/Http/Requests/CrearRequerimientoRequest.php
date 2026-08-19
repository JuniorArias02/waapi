<?php

namespace App\Modulos\Requerimientos\Http\Requests;

use App\Modulos\Requerimientos\Dominio\Enumeraciones\EstadoRequerimiento;
use App\Modulos\Requerimientos\Dominio\Enumeraciones\Prioridad;
use App\Modulos\Requerimientos\Dominio\Enumeraciones\TipoRequerimiento;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class CrearRequerimientoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'proyecto_id' => 'required|integer|exists:proyectos,id',
            'sede_id' => 'nullable|integer', // Aún no validamos existencia en 'sedes' porque el módulo no existe, se hará luego.
            'codigo' => 'required|string|max:50',
            'titulo' => 'required|string|max:200',
            'descripcion' => 'nullable|string',
            'tipo' => ['required', new Enum(TipoRequerimiento::class)],
            'prioridad' => ['required', new Enum(Prioridad::class)],
            'estado' => ['nullable', new Enum(EstadoRequerimiento::class)],
            'solicitante' => 'nullable|string|max:150',
            'fecha_solicitud' => 'nullable|date',
            'fecha_resolucion' => 'nullable|date|after_or_equal:fecha_solicitud',
            'observaciones' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'proyecto_id.required' => 'Debe seleccionar un proyecto.',
            'proyecto_id.exists' => 'El proyecto seleccionado no es válido.',
            'codigo.required' => 'El código del requerimiento es obligatorio.',
            'titulo.required' => 'El título del requerimiento es obligatorio.',
            'tipo.required' => 'El tipo de requerimiento es obligatorio.',
            'tipo.Illuminate\Validation\Rules\Enum' => 'El tipo de requerimiento no es válido.',
            'prioridad.required' => 'La prioridad es obligatoria.',
            'prioridad.Illuminate\Validation\Rules\Enum' => 'La prioridad proporcionada no es válida.',
            'estado.Illuminate\Validation\Rules\Enum' => 'El estado proporcionado no es válido.',
            'fecha_resolucion.after_or_equal' => 'La fecha de resolución debe ser posterior o igual a la fecha de solicitud.',
        ];
    }
}
