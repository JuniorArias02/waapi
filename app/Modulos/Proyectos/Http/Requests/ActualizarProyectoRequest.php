<?php

namespace App\Modulos\Proyectos\Http\Requests;

use App\Modulos\Proyectos\Dominio\Enumeraciones\EstadoProyecto;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class ActualizarProyectoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'empresa_id' => 'required|integer|exists:empresas,id',
            'nombre' => 'required|string|max:200',
            'codigo' => 'required|string|max:50',
            'descripcion' => 'nullable|string',
            'tipo' => 'nullable|string|max:50',
            'estado' => ['nullable', new Enum(EstadoProyecto::class)],
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
            'observaciones' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'empresa_id.required' => 'Debe seleccionar una empresa.',
            'empresa_id.exists' => 'La empresa seleccionada no es válida.',
            'nombre.required' => 'El nombre del proyecto es obligatorio.',
            'codigo.required' => 'El código del proyecto es obligatorio.',
            'fecha_fin.after_or_equal' => 'La fecha de fin debe ser posterior o igual a la fecha de inicio.',
            'estado.Illuminate\Validation\Rules\Enum' => 'El estado proporcionado no es válido.',
        ];
    }
}
