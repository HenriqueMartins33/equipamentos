<?php

namespace Database\Factories;
use App\Models\Reserva;
use App\Models\User;
use Database\Seeders\EmprestimoSeeder;
use Illuminate\Database\Eloquent\Factories\Factory;

class EmprestimoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'reserva_id' => Reserva::where('estado', 'aprovada')->doesntHave('emprestimo')->inRandomOrder()->first()->id,
            'gestor_id' => User::where('role', 'gestor')->inRandomOrder()->first()->id,
            'data_levantamento' => now()->format('Y-m-d'),
            'data_devolucao' => null,
            'observacoes_devolucao' => null,
        ];
    }
}
