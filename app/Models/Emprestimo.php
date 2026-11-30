<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Emprestimo extends Model
{
    use HasFactory;
    protected $fillable = [
        'reserva_id',
        'gestor_id',
        'data_levantamento',
        'data_devolucao',
        'observacoes_devolucao',
    ];
    public function reserva()
    {
        return $this->belongsTo(Reserva::class);
    }

    public function gestor()
    {
        return $this->belongsTo(User::class, 'gestor_id');
    }
}
