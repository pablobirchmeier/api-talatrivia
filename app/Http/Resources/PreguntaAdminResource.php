<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PreguntaAdminResource extends JsonResource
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
            'texto_pregunta' => $this->texto_pregunta,
            'dificultad' => $this->dificultad,
            'puntos' => $this->puntos,
            'opciones' => OpcionPreguntaAdminResource::collection($this->whenLoaded('opciones')),
            'creado_en' => $this->created_at?->format('Y-m-d H:i:s'),
            'actualizado_en' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
