<?php

namespace App\Modulos\CiclosPrueba\Http\Requests;

use App\Modulos\CiclosPrueba\Dominio\Enumeraciones\EstadoCicloPrueba;
use App\Modulos\CiclosPrueba\Dominio\Enumeraciones\ResultadoActividadCiclo;
use App\Modulos\CiclosPrueba\Dominio\Enumeraciones\TipoActividadCiclo;
use App\Modulos\CiclosPrueba\Dominio\Enumeraciones\TipoCicloPrueba;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class ActualizarCicloPruebaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'proyecto_id' => 'required|integer|exists:proyectos,id',
            'version_id' => 'nullable|integer|exists:versiones,id',
            'nombre' => 'required|string|max:150',
            'descripcion' => 'nullable|string',
            'tipo' => ['nullable', new Enum(TipoCicloPrueba::class)],
            'estado' => ['nullable', new Enum(EstadoCicloPrueba::class)],
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
            'objetivo' => 'nullable|string',
            'alcance' => 'nullable|string',
            'conclusion' => 'nullable|string',
            'observaciones' => 'nullable|string',
            
            // Validación de actividades anidadas
            'actividades' => 'nullable|array',
            'actividades.*.orden' => 'required|integer|min:1',
            'actividades.*.titulo' => 'required|string|max:200',
            'actividades.*.descripcion' => 'nullable|string',
            'actividades.*.tipo' => ['nullable', new Enum(TipoActividadCiclo::class)],
            'actividades.*.resultado' => ['nullable', new Enum(ResultadoActividadCiclo::class)],
            'actividades.*.fecha_inicio' => 'nullable|date',
            'actividades.*.fecha_fin' => 'nullable|date|after_or_equal:actividades.*.fecha_inicio',
            'actividades.*.observaciones' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'proyecto_id.required' => 'Debe seleccionar un proyecto.',
            'nombre.required' => 'El nombre del ciclo es obligatorio.',
            'actividades.*.orden.required' => 'Cada actividad debe tener un orden.',
            'actividades.*.titulo.required' => 'Cada actividad debe tener un título.',
        ];
    }
}
