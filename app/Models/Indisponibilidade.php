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

    public function equipamento()
    {
        return $this->belongsTo(Equipamento::class);
    }

    public function gestor()
    {
        return $this->belongsTo(User::class, 'gestor_id');
    }
}
