<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RespuestaResource extends JsonResource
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
            'pregunta_id' => $this->pregunta_id,
            'opcion_seleccionada_id' => $this->opcion_pregunta_id,
            'es_correcta' => $this->es_correcta,
            'puntos_obtenidos' => $this->puntos_obtenidos,
            'respondida_en' => $this->created_at?->format('Y-m-d H:i:s'),
        ];
    }
}
