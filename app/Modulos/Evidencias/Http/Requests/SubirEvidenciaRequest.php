<?php

namespace App\Modulos\Evidencias\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubirEvidenciaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // 50 MB en Kilobytes
        $maxSize = 50 * 1024;
        
        // Obtenemos los mimes permitidos del .env o usamos el valor por defecto
        $allowedMimes = env('FILES_ALLOWED_TYPES', 'jpg,jpeg,png,webp,pdf,doc,docx,xls,xlsx,mp4,webm');

        return [
            'proyecto_id' => 'required|integer|exists:proyectos,id',
            'incidencia_id' => 'nullable|integer|exists:incidencias,id',
            'ejecucion_id' => 'nullable|integer|exists:ejecuciones_caso_prueba,id',
            'actividad_ciclo_id' => 'nullable|integer|exists:actividades_ciclo,id',
            'descripcion' => 'nullable|string',
            'archivo' => [
                'required',
                'file',
                'mimes:' . $allowedMimes,
                'max:' . $maxSize,
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'proyecto_id.required' => 'El ID del proyecto es obligatorio.',
            'archivo.required' => 'Debe adjuntar un archivo.',
            'archivo.file' => 'El elemento subido debe ser un archivo válido.',
            'archivo.mimes' => 'El tipo de archivo no está permitido. Tipos válidos: ' . env('FILES_ALLOWED_TYPES'),
            'archivo.max' => 'El archivo no debe pesar más de 50MB.',
        ];
    }
}
