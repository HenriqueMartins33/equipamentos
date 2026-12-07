<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            CategoriaSeeder::class,
            EquipamentoSeeder::class,
            // ReservaSeeder::class,
            // EmprestimoSeeder::class,
            // IndisponibilidadeSeeder::class,
        ]);
    }
}