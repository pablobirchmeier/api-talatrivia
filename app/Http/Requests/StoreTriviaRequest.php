<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTriviaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->esAdmin();
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
            'activa' => ['sometimes', 'boolean'],
            'preguntas' => ['required', 'array', 'min:1'],
            'preguntas.*' => ['required', 'integer', 'exists:preguntas,id'],
            'usuarios' => ['sometimes', 'array'],
            'usuarios.*' => ['required', 'integer', 'exists:users,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre de la trivia es obligatorio',
            'nombre.max' => 'El nombre no puede tener más de 255 caracteres',
            'preguntas.required' => 'Debe asignar al menos una pregunta',
            'preguntas.min' => 'Debe asignar al menos una pregunta',
            'preguntas.*.exists' => 'Una o más preguntas no existen',
            'usuarios.*.exists' => 'Uno o más usuarios no existen',
        ];
    }
}
