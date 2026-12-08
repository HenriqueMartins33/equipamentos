<?php

namespace Database\Seeders;

use App\Models\Equipamento;
use App\Models\Indisponibilidade;
use App\Models\User;
use Illuminate\Database\Seeder;

class IndisponibilidadeSeeder extends Seeder
{
    public function run(): void
    {
        $gestor = User::where('role', 'gestor')->first() ?? User::first();
        if (! $gestor) {
            return;
        }

        $equipamentosLivres = Equipamento::where('estado', 'disponivel')
            ->whereDoesntHave('reservas')
            ->take(4)
            ->get();

        if ($equipamentosLivres->count() < 4) {
            return;
        }


        $motivosAtivos = [
            'Manutenção preventiva e calibração anual.',
            'Substituição de bateria e cabo de alimentação.',
        ];

        foreach ([0, 1] as $i) {
            Indisponibilidade::create([
                'equipamento_id' => $equipamentosLivres[$i]->id,
                'gestor_id' => $gestor->id,
                'motivo' => $motivosAtivos[$i],
                'data_inicio' => today()->subDay()->toDateString(),
                'data_fim' => today()->addDays(3 + $i)->toDateString(),
            ]);

            $equipamentosLivres[$i]->update(['estado' => 'indisponivel']);
        }


        Indisponibilidade::create([
            'equipamento_id' => $equipamentosLivres[2]->id,
            'gestor_id' => $gestor->id,
            'motivo' => 'Atualização de firmware agendada.',
            'data_inicio' => today()->addDays(5)->toDateString(),
            'data_fim' => today()->addDays(7)->toDateString(),
        ]);

        Indisponibilidade::create([
            'equipamento_id' => $equipamentosLivres[3]->id,
            'gestor_id' => $gestor->id,
            'motivo' => 'Limpeza interna e verificação técnica concluída.',
            'data_inicio' => today()->subDays(10)->toDateString(),
            'data_fim' => today()->subDays(6)->toDateString(),
        ]);
    }
}
