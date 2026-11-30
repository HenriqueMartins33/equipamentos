<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'equipamento_id',
        'gestor_id',
        'data_inicio',
        'data_fim',
        'estado',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function equipamento()
    {
        return $this->belongsTo(Equipamento::class);
    }

    public function gestor()
    {
        return $this->belongsTo(User::class, 'gestor_id');
    }

    public function emprestimo()
    {
        return $this->hasOne(Emprestimo::class);
    }
}
