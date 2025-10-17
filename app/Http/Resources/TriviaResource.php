<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TriviaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion,
            'activa' => $this->activa,
            'total_preguntas' => $this->whenLoaded('preguntas', fn() => $this->preguntas->count()),
            'preguntas' => PreguntaResource::collection($this->whenLoaded('preguntas')),
            'creado_en' => $this->created_at?->format('Y-m-d H:i:s'),
        ];
    }
}
