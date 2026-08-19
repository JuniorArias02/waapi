<?php

namespace App\Modulos\Documentos\Http\Requests;

use App\Modulos\Documentos\Dominio\Enumeraciones\TipoDocumento;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class SubirDocumentoRequest extends FormRequest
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
        $allowedMimes = env('FILES_ALLOWED_TYPES', 'pdf,doc,docx,xls,xlsx,txt');

        return [
            'proyecto_id' => 'required|integer|exists:proyectos,id',
            'ciclo_prueba_id' => 'nullable|integer|exists:ciclos_prueba,id',
            'requerimiento_id' => 'nullable|integer|exists:requerimientos,id',
            'tipo' => ['required', new Enum(TipoDocumento::class)],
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
            'tipo.required' => 'El tipo de documento es obligatorio.',
            'archivo.required' => 'Debe adjuntar un archivo.',
            'archivo.file' => 'El elemento subido debe ser un archivo válido.',
            'archivo.mimes' => 'El tipo de archivo no está permitido. Tipos válidos: ' . env('FILES_ALLOWED_TYPES'),
            'archivo.max' => 'El archivo no debe pesar más de 50MB.',
        ];
    }
}
