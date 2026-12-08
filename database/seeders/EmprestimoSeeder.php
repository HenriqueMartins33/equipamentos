<?php

namespace Database\Seeders;

use App\Models\Emprestimo;
use App\Models\Reserva;
use App\Models\User;
use Illuminate\Database\Seeder;

class EmprestimoSeeder extends Seeder
{
    public function run(): void
    {
        $gestor = User::where('role', 'gestor')->first() ?? User::first();
        if (! $gestor) {
            return;
        }

        $reservas = Reserva::with('equipamento')
            ->where('estado', 'aprovada')
            ->where('data_inicio', '<=', now())
            ->doesntHave('emprestimo')
            ->get();

        foreach ($reservas as $reserva) {
            if ($reserva->data_fim->isPast()) {
                Emprestimo::create([
                    'reserva_id' => $reserva->id,
                    'gestor_id' => $gestor->id,
                    'data_levantamento' => $reserva->data_inicio->toDateString(),
                    'data_devolucao' => $reserva->data_fim->toDateString(),
                    'observacoes_devolucao' => 'Equipamento devolvido em boas condições.',
                ]);

                $reserva->update(['estado' => 'concluida']);
            } else {
                Emprestimo::create([
                    'reserva_id' => $reserva->id,
                    'gestor_id' => $gestor->id,
                    'data_levantamento' => $reserva->data_inicio->toDateString(),
                    'data_devolucao' => null,
                    'observacoes_devolucao' => null,
                ]);

                $reserva->equipamento->update(['estado' => 'emprestado']);
            }
        }
    }
}
