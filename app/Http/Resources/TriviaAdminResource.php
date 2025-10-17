<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TriviaAdminResource extends JsonResource
{
    /**
     * Transformar el recurso en un array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion,
            'activa' => $this->activa,
            'total_preguntas' => $this->whenLoaded('preguntas', fn() => $this->preguntas->count()),
            'total_usuarios_asignados' => $this->whenLoaded('usuarios', fn() => $this->usuarios->count()),
            'preguntas' => PreguntaAdminResource::collection($this->whenLoaded('preguntas')),
            'usuarios' => UserResource::collection($this->whenLoaded('usuarios')),
            'creado_en' => $this->created_at?->format('Y-m-d H:i:s'),
            'actualizado_en' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
