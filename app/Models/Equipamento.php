<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipamento extends Model
{
    protected $fillable = [
        'codigo',
        'nome',
        'descricao',
        'estado',
        'categoria_id',
    ];
}
