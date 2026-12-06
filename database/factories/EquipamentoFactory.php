<?php

namespace Database\Factories;

use App\Models\Equipamento;
use Illuminate\Database\Eloquent\Factories\Factory;


class EquipamentoFactory extends Factory
{
    
   public function definition(): array
    {
        return [
            'nome' => fake()->unique()->word(),
            'descricao' => fake()->sentence(),
            'codigo' => fake()->unique()->word(),
            'estado' => fake()->randomElement(['disponivel','emprestado','indisponivel']),
            'categoria_id' => \App\Models\Categoria::factory(),
            
        ];
    }
}
