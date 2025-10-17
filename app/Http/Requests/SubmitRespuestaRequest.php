<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubmitRespuestaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'opcion_pregunta_id' => ['required', 'integer', 'exists:opciones_pregunta,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'opcion_pregunta_id.required' => 'Debe seleccionar una opción',
            'opcion_pregunta_id.exists' => 'La opción seleccionada no existe',
        ];
    }
}
