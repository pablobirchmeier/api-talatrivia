<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RankingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'posicion' => $this->additional['posicion'] ?? null,
            'usuario' => [
                'id' => $this->usuario->id,
                'nombre' => $this->usuario->nombre,
                'email' => $this->usuario->email,
            ],
            'puntaje' => $this->puntaje,
            'completada_en' => $this->completada_en?->format('Y-m-d H:i:s'),
        ];
    }
}
