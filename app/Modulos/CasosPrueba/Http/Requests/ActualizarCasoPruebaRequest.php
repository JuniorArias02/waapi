<?php

namespace App\Modulos\CasosPrueba\Http\Requests;

use App\Modulos\CasosPrueba\Dominio\Enumeraciones\EstadoCasoPrueba;
use App\Modulos\CasosPrueba\Dominio\Enumeraciones\Prioridad;
use App\Modulos\CasosPrueba\Dominio\Enumeraciones\TipoCasoPrueba;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class ActualizarCasoPruebaRequest extends FormRequest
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
            'codigo' => 'required|string|max:50',
            'titulo' => 'required|string|max:200',
            'descripcion' => 'nullable|string',
            'precondiciones' => 'nullable|string',
            'resultado_esperado' => 'nullable|string',
            'prioridad' => ['nullable', new Enum(Prioridad::class)],
            'tipo' => ['nullable', new Enum(TipoCasoPrueba::class)],
            'estado' => ['nullable', new Enum(EstadoCasoPrueba::class)],
            
            // Validación de los pasos anidados
            'pasos' => 'nullable|array',
            'pasos.*.orden' => 'required|integer|min:1',
            'pasos.*.descripcion' => 'required|string',
            'pasos.*.resultado_esperado' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'proyecto_id.required' => 'Debe seleccionar un proyecto.',
            'codigo.required' => 'El código del caso de prueba es obligatorio.',
            'titulo.required' => 'El título es obligatorio.',
            'estado.Illuminate\Validation\Rules\Enum' => 'El estado proporcionado no es válido.',
            'pasos.*.orden.required' => 'Cada paso debe tener un orden especificado.',
            'pasos.*.descripcion.required' => 'Cada paso debe tener una descripción.',
        ];
    }
}
