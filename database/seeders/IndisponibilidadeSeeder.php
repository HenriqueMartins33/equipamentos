<?php

namespace Database\Seeders;
use \App\Models\Indisponibilidade;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class IndisponibilidadeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Indisponibilidade::factory()->count(3)->create();
    }
}
