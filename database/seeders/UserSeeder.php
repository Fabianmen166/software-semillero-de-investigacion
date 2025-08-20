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
        // Directora
        User::updateOrCreate(
            ['email' => 'directora@example.com'],
            [
                'name' => 'Usuario Directora',
                'password' => Hash::make('password'),
                'role' => 'directora',
                'email_verified_at' => now(),
            ]
        );

        // Director de Grupo
        User::updateOrCreate(
            ['email' => 'director.grupo@example.com'],
            [
                'name' => 'Usuario Director de Grupo',
                'password' => Hash::make('password'),
                'role' => 'director_grupo',
                'email_verified_at' => now(),
            ]
        );

        // Aprendiz
        User::updateOrCreate(
            ['email' => 'aprendiz@example.com'],
            [
                'name' => 'Usuario Aprendiz',
                'password' => Hash::make('password'),
                'role' => 'aprendiz',
                'email_verified_at' => now(),
            ]
        );
    }
}
