<?php

namespace Database\Seeders;

use App\Models\Equipamento;
use App\Models\Reserva;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReservaSeeder extends Seeder
{
    public function run(): void
    {
        $utilizadores = User::where('role', 'utilizador')->get();
        if ($utilizadores->isEmpty()) {
            $utilizadores = User::all();
        }

        $gestor = User::where('role', 'gestor')->first() ?? User::first();
        $equipamentos = Equipamento::orderBy('id')->take(11)->get();

        if ($equipamentos->count() < 11 || $utilizadores->isEmpty() || ! $gestor) {
            return;
        }

        foreach ([0, 1, 2] as $i) {
            Reserva::create([
                'user_id' => $utilizadores[$i % $utilizadores->count()]->id,
                'equipamento_id' => $equipamentos[$i]->id,
                'aprovado_por' => $gestor->id,
                'data_inicio' => now()->subDays($i + 1)->startOfDay(),
                'data_fim' => now()->addDays(3 + $i)->endOfDay(),
                'estado' => 'aprovada',
                'observacoes' => 'Reserva aprovada para aula prática.',
            ]);
        }


        foreach ([3, 4] as $i) {
            Reserva::create([
                'user_id' => $utilizadores[$i % $utilizadores->count()]->id,
                'equipamento_id' => $equipamentos[$i]->id,
                'aprovado_por' => $gestor->id,
                'data_inicio' => now()->subDays(12)->startOfDay(),
                'data_fim' => now()->subDays(7)->endOfDay(),
                'estado' => 'aprovada',
                'observacoes' => 'Trabalho de laboratório concluído.',
            ]);
        }


        foreach ([5, 6] as $i) {
            Reserva::create([
                'user_id' => $utilizadores[$i % $utilizadores->count()]->id,
                'equipamento_id' => $equipamentos[$i]->id,
                'aprovado_por' => $gestor->id,
                'data_inicio' => now()->addDay()->startOfDay(),
                'data_fim' => now()->addDays(4)->endOfDay(),
                'estado' => 'aprovada',
                'observacoes' => 'Pronta para levantamento pelo utilizador.',
            ]);
        }


        foreach ([7, 8, 9] as $i) {
            Reserva::create([
                'user_id' => $utilizadores[$i % $utilizadores->count()]->id,
                'equipamento_id' => $equipamentos[$i]->id,
                'aprovado_por' => null,
                'data_inicio' => now()->addDays(5)->startOfDay(),
                'data_fim' => now()->addDays(8)->endOfDay(),
                'estado' => 'pendente',
                'observacoes' => 'Aguarda aprovação do gestor.',
            ]);
        }


        Reserva::create([
            'user_id' => $utilizadores->first()->id,
            'equipamento_id' => $equipamentos[10]->id,
            'aprovado_por' => $gestor->id,
            'data_inicio' => now()->addDays(2)->startOfDay(),
            'data_fim' => now()->addDays(3)->endOfDay(),
            'estado' => 'rejeitada',
            'observacoes' => 'Pedido para projeto pessoal.',
            'motivo_rejeicao' => 'Equipamento reservado prioritariamente para aulas.',
        ]);
    }
}
