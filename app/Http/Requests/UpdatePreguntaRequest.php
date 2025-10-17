<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePreguntaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->esAdmin();
    }

    public function rules(): array
    {
        return [
            'texto_pregunta' => ['sometimes', 'string'],
            'dificultad' => ['sometimes', 'in:facil,medio,dificil'],
            'opciones' => ['sometimes', 'array', 'min:2'],
            'opciones.*.texto_opcion' => ['required', 'string'],
            'opciones.*.es_correcta' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'texto_pregunta.string' => 'El texto de la pregunta debe ser una cadena de texto',
            'dificultad.in' => 'La dificultad debe ser facil, medio o dificil',
        ];
    }
}
