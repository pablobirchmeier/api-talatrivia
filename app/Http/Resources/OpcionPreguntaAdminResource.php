<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OpcionPreguntaAdminResource extends JsonResource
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
            'texto_opcion' => $this->texto_opcion,
            'es_correcta' => $this->es_correcta,
            'creado_en' => $this->created_at?->format('Y-m-d H:i:s'),
        ];
    }
}
