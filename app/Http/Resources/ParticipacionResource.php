<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ParticipacionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'trivia' => new TriviaResource($this->whenLoaded('trivia')),
            'usuario' => new UserResource($this->whenLoaded('usuario')),
            'puntaje' => $this->puntaje,
            'completada' => $this->completada,
            'iniciada_en' => $this->iniciada_en?->format('Y-m-d H:i:s'),
            'completada_en' => $this->completada_en?->format('Y-m-d H:i:s'),
        ];
    }
}
