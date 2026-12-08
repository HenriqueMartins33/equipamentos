<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipamento extends Model
{
    use HasFactory;

    public const ESTADOS = [
        'disponivel' => 'Disponível',
        'emprestado' => 'Emprestado',
        'indisponivel' => 'Indisponível',
    ];

    protected $fillable = [
        'codigo',
        'nome',
        'descricao',
        'estado',
        'categoria_id',
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public function reservas()
    {
        return $this->hasMany(Reserva::class);
    }

    public function indisponibilidades()
    {
        return $this->hasMany(Indisponibilidade::class);
    }
}
