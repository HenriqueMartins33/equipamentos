<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Equipamento;
use Illuminate\Database\Seeder;

class EquipamentoSeeder extends Seeder
{
    public function run(): void
    {
        Equipamento::factory()
            ->count(20)
            ->recycle(Categoria::all())
            ->create();
    }
}