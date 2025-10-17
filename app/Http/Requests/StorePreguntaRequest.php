<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePreguntaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->esAdmin();
    }

    public function rules(): array
    {
        return [
            'texto_pregunta' => ['required', 'string'],
            'dificultad' => ['required', 'in:facil,medio,dificil'],
            'opciones' => ['required', 'array', 'min:2', 'max:10'],
            'opciones.*.texto_opcion' => ['required', 'string'],
            'opciones.*.es_correcta' => ['required', 'boolean'],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $opciones = $this->input('opciones', []);
            $correctas = collect($opciones)->where('es_correcta', true)->count();

            if ($correctas !== 1) {
                $validator->errors()->add('opciones', 'Debe haber exactamente una opción correcta');
            }
        });
    }

    public function messages(): array
    {
        return [
            'texto_pregunta.required' => 'El texto de la pregunta es obligatorio',
            'dificultad.required' => 'La dificultad es obligatoria',
            'dificultad.in' => 'La dificultad debe ser facil, medio o dificil',
            'opciones.required' => 'Las opciones son obligatorias',
            'opciones.min' => 'Debe haber al menos 2 opciones',
            'opciones.max' => 'No puede haber más de 10 opciones',
            'opciones.*.texto_opcion.required' => 'El texto de cada opción es obligatorio',
            'opciones.*.es_correcta.required' => 'Debe especificar si cada opción es correcta',
        ];
    }
}
