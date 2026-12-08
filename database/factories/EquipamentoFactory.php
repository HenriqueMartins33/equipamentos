<?php

namespace Database\Factories;

use App\Models\Categoria;
use Illuminate\Database\Eloquent\Factories\Factory;

class EquipamentoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'codigo' => fake()->unique()->bothify('EQ-####'),
            'nome' => fake()->randomElement([
                'Portátil Dell',
                'Projetor Epson',
                'Câmara Canon',
                'Microfone USB',
                'Tripé',
                'Osciloscópio',
                'Multímetro',
                'Coluna Bluetooth',
                'Tablet Samsung',
                'Berbequim',
            ]),
            'descricao' => fake()->sentence(),
            'estado' => fake()->randomElement(['disponivel', 'emprestado', 'indisponivel']),
            'categoria_id' => Categoria::factory(),
        ];
    }
}