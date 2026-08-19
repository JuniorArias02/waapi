<?php

namespace App\Modulos\Versiones\Http\Requests;

use App\Modulos\Versiones\Dominio\Enumeraciones\EstadoVersion;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class ActualizarVersionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'proyecto_id' => 'required|integer|exists:proyectos,id',
            'nombre' => 'required|string|max:100',
            'version' => 'required|string|max:50',
            'descripcion' => 'nullable|string',
            'fecha_lanzamiento' => 'nullable|date',
            'estado' => ['nullable', new Enum(EstadoVersion::class)],
            'observaciones' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'proyecto_id.required' => 'Debe seleccionar un proyecto.',
            'proyecto_id.exists' => 'El proyecto seleccionado no es válido.',
            'nombre.required' => 'El nombre de la versión es obligatorio.',
            'version.required' => 'La versión (ej. v1.0.0) es obligatoria.',
            'estado.Illuminate\Validation\Rules\Enum' => 'El estado proporcionado no es válido.',
        ];
    }
}
