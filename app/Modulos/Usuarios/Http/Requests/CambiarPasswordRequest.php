<?php

namespace App\Modulos\Usuarios\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CambiarPasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'password_actual' => 'required|string',
            'nuevo_password' => 'required|string|min:8|confirmed',
        ];
    }

    public function messages(): array
    {
        return [
            'password_actual.required' => 'La contraseña actual es obligatoria.',
            'nuevo_password.required' => 'La nueva contraseña es obligatoria.',
            'nuevo_password.min' => 'La nueva contraseña debe tener al menos 8 caracteres.',
            'nuevo_password.confirmed' => 'La confirmación de la nueva contraseña no coincide.',
        ];
    }
}
