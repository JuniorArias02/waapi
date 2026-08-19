<?php

namespace App\Modulos\Ejecuciones\Http\Requests;

use App\Modulos\Ejecuciones\Dominio\Enumeraciones\ResultadoEjecucion;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class CrearEjecucionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ciclo_prueba_id' => 'required|integer|exists:ciclos_prueba,id',
            'caso_prueba_id' => 'required|integer|exists:casos_prueba,id',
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
            'ciclo_prueba_id.required' => 'El ID del ciclo de prueba es obligatorio.',
            'caso_prueba_id.required' => 'El ID del caso de prueba es obligatorio.',
            'resultado.required' => 'El resultado de la ejecución es obligatorio.',
            'fecha_ejecucion.required' => 'La fecha de ejecución es obligatoria.',
        ];
    }
}
