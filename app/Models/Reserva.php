<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Reserva extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'equipamento_id',
        'aprovado_por',
        'data_inicio',
        'data_fim',
        'estado',
        'observacoes',
        'motivo_rejeicao',
    ];

    protected function casts(): array
    {
        return [
            'data_inicio' => 'datetime',
            'data_fim' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function equipamento()
    {
        return $this->belongsTo(Equipamento::class);
    }

    public function aprovador()
    {
        return $this->belongsTo(User::class, 'aprovado_por');
    }

    public function emprestimo()
    {
        return $this->hasOne(Emprestimo::class);
    }

    public static function temConflito(int $equipamentoId, string $dataInicio, string $dataFim, ?int $ignorarReservaId = null): ?string
    {
        $conflitoReserva = self::where('equipamento_id', $equipamentoId)
            ->where('estado', 'aprovada')
            ->when($ignorarReservaId, fn ($q) => $q->where('id', '!=', $ignorarReservaId))
            ->where('data_inicio', '<', $dataFim)
            ->where('data_fim', '>', $dataInicio)
            ->exists();

        if ($conflitoReserva) {
            return 'O equipamento já possui uma reserva aprovada neste período.';
        }

        $conflitoIndisponibilidade = Indisponibilidade::where('equipamento_id', $equipamentoId)
            ->where('data_inicio', '<', $dataFim)
            ->where('data_fim', '>', $dataInicio)
            ->exists();

        if ($conflitoIndisponibilidade) {
            return 'O equipamento encontra-se indisponível (manutenção/bloqueio) neste período.';
        }

        return null;
    }
}
