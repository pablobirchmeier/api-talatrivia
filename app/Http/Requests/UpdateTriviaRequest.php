<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTriviaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->esAdmin();
    }

    public function rules(): array
    {
        return [
            'nombre' => ['sometimes', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
            'activa' => ['sometimes', 'boolean'],
            'preguntas' => ['sometimes', 'array', 'min:1'],
            'preguntas.*' => ['required', 'integer', 'exists:preguntas,id'],
            'usuarios' => ['sometimes', 'array'],
            'usuarios.*' => ['required', 'integer', 'exists:users,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.string' => 'El nombre debe ser una cadena de texto',
            'nombre.max' => 'El nombre no puede tener más de 255 caracteres',
            'activa.boolean' => 'El campo activa debe ser verdadero o falso',
        ];
    }
}
