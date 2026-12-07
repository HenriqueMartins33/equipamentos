<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            'Informática',
            'Áudio e Vídeo',
            'Fotografia',
            'Laboratório',
            'Ferramentas',
        ];

        foreach ($categorias as $nome) {
            Categoria::create([
                'nome' => $nome,
                'descricao' => "Equipamentos da categoria {$nome}.",
            ]);
        }
    }
}