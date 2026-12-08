<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EmprestimoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'reserva_id' => $this->reserva_id,
            'gestor_id' => $this->gestor_id,
            'data_levantamento' => $this->data_levantamento ? Carbon::parse($this->data_levantamento)->toDateString() : null,
            'data_devolucao' => $this->data_devolucao ? Carbon::parse($this->data_devolucao)->toDateString() : null,
            'observacoes_devolucao' => $this->observacoes_devolucao,
            'ativo' => is_null($this->data_devolucao),
            'reserva' => $this->whenLoaded('reserva', fn () => [
                'id' => $this->reserva->id,
                'estado' => $this->reserva->estado,
                'utilizador' => $this->reserva->relationLoaded('user') ? [
                    'id' => $this->reserva->user->id,
                    'name' => $this->reserva->user->name,
                    'email' => $this->reserva->user->email,
                ] : null,
                'equipamento' => $this->reserva->relationLoaded('equipamento') ? [
                    'id' => $this->reserva->equipamento->id,
                    'codigo' => $this->reserva->equipamento->codigo,
                    'nome' => $this->reserva->equipamento->nome,
                    'estado' => $this->reserva->equipamento->estado,
                ] : null,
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
