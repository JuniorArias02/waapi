<?php

namespace App\Modulos\Ejecuciones\Http\Requests;

use App\Modulos\Ejecuciones\Dominio\Enumeraciones\ResultadoEjecucion;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class ActualizarEjecucionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'sede_id' => 'nullable|integer|exists:sedes,id',
            'resultado' => ['required', new Enum(ResultadoEjecucion::class)],
            'observaciones' => 'nullable|string',
            'fecha_ejecucion' => 'required|date',
            'duracion_segundos' => 'nullable|integer|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'resultado.required' => 'El resultado de la ejecución es obligatorio.',
            'fecha_ejecucion.required' => 'La fecha de ejecución es obligatoria.',
        ];
    }
}
