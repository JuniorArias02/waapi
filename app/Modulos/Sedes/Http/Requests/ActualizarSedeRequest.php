<?php

namespace App\Modulos\Sedes\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ActualizarSedeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'proyecto_id' => 'required|integer|exists:proyectos,id',
            'nombre' => 'required|string|max:150',
            'codigo' => 'required|string|max:50',
            'direccion' => 'nullable|string|max:255',
            'ciudad' => 'nullable|string|max:100',
            'departamento' => 'nullable|string|max:100',
            'contacto' => 'nullable|string|max:150',
            'telefono' => 'nullable|string|max:50',
            'observaciones' => 'nullable|string',
            'activo' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'proyecto_id.required' => 'Debe seleccionar un proyecto.',
            'proyecto_id.exists' => 'El proyecto seleccionado no es válido.',
            'nombre.required' => 'El nombre de la sede es obligatorio.',
            'codigo.required' => 'El código de la sede es obligatorio.',
            'activo.boolean' => 'El campo activo debe ser verdadero o falso.',
        ];
    }
}
