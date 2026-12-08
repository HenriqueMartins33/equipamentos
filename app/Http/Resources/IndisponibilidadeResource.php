<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class IndisponibilidadeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'equipamento_id' => $this->equipamento_id,
            'gestor_id' => $this->gestor_id,
            'motivo' => $this->motivo,
            'data_inicio' => $this->data_inicio?->toDateString(),
            'data_fim' => $this->data_fim?->toDateString(),
            'ativa' => $this->estaAtiva(),
            'equipamento' => $this->whenLoaded('equipamento', fn () => [
                'id' => $this->equipamento->id,
                'codigo' => $this->equipamento->codigo,
                'nome' => $this->equipamento->nome,
                'estado' => $this->equipamento->estado,
            ]),
            'gestor' => $this->whenLoaded('gestor', fn () => $this->gestor ? [
                'id' => $this->gestor->id,
                'name' => $this->gestor->name,
                'email' => $this->gestor->email,
            ] : null),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
