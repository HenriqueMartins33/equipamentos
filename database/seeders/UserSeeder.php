<?php

namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin Teste',
            'email' => 'admin@uac.pt',
            'password' => Hash::make('password'),
            'role' => 'administrador',
        ]);

        User::create([
            'name' => 'Gestor Teste',
            'email' => 'gestor@uac.pt',
            'password' => Hash::make('password'),
            'role' => 'gestor',
        ]);

        User::create([
            'name' => 'Utilizador Teste',
            'email' => 'user@uac.pt',
            'password' => Hash::make('password'),
            'role' => 'utilizador',
        ]);

        // Extra random utilizadores for testing
        User::factory()->count(5)->create();
    }
}
