<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Indisponibilidade extends Model
{
    use HasFactory;

    protected $fillable = [
        'equipamento_id',
        'gestor_id',
        'motivo',
        'data_inicio',
        'data_fim',
    ];

    protected function casts(): array
    {
        return [
            'data_inicio' => 'date',
            'data_fim' => 'date',
        ];
    }

    public function equipamento()
    {
        return $this->belongsTo(Equipamento::class);
    }

    public function gestor()
    {
        return $this->belongsTo(User::class, 'gestor_id');
    }

    public function estaAtiva(): bool
    {
        $hoje = today();

        return $this->data_inicio->lte($hoje) && $this->data_fim->gte($hoje);
    }
}
