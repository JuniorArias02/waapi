<?php

namespace App\Modulos\Empresas\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ActualizarEmpresaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => 'required|string|max:200',
            'identificacion' => 'nullable|string|max:100',
            'contacto' => 'nullable|string|max:150',
            'email' => 'nullable|email|max:150',
            'telefono' => 'nullable|string|max:50',
            'observaciones' => 'nullable|string',
            'activo' => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre de la empresa es obligatorio.',
            'nombre.max' => 'El nombre no puede tener más de 200 caracteres.',
            'email.email' => 'El formato del correo electrónico no es válido.',
        ];
    }
}
