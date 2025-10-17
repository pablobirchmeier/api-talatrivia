<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PreguntaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'texto_pregunta' => $this->texto_pregunta,
            'opciones' => OpcionPreguntaResource::collection($this->whenLoaded('opciones')),
        ];
    }
}
