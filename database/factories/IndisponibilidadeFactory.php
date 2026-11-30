<?php
namespace Database\Factories;
use App\Models\Equipamento;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class IndisponibilidadeFactory extends Factory
{
    public function definition(): array
    {
        $inicio = fake()->dateTimeBetween('now', '+15 days');
        $fim = (clone $inicio)->modify('+' . rand(1, 5) . ' days');

        return [
            'equipamento_id' => Equipamento::inRandomOrder()->first()->id,
            'gestor_id' => User::where('role', 'gestor')->inRandomOrder()->first()->id,
            'motivo' => fake()->randomElement(['Manutenção preventiva', 'Avaria técnica', 'Calibração', 'Peça em falta']),
            'data_inicio' => $inicio->format('Y-m-d'),
            'data_fim' => $fim->format('Y-m-d'),
        ];
    }
}
