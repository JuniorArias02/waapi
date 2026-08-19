<?php

namespace App\Modulos\Usuarios\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ActualizarUsuarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = $this->user('api')->id;

        return [
            'nombre' => 'required|string|max:150',
            'email' => 'required|email|max:150|unique:usuarios,email,' . $userId,
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.max' => 'El nombre no puede tener más de 150 caracteres.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'El formato del correo electrónico no es válido.',
            'email.max' => 'El correo electrónico no puede tener más de 150 caracteres.',
            'email.unique' => 'Este correo electrónico ya está en uso por otro usuario.',
        ];
    }
}
