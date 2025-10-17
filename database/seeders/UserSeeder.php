<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'nombre' => 'Administrador',
            'email' => 'admin@talatrivia.com',
            'password' => Hash::make('password123'),
            'rol' => 'admin',
        ]);

        $jugadores = [
            ['nombre' => 'Juan Pérez', 'email' => 'juan.perez@example.com'],
            ['nombre' => 'María González', 'email' => 'maria.gonzalez@example.com'],
            ['nombre' => 'Carlos López', 'email' => 'carlos.lopez@example.com'],
            ['nombre' => 'Ana Martínez', 'email' => 'ana.martinez@example.com'],
            ['nombre' => 'Pedro Rodríguez', 'email' => 'pedro.rodriguez@example.com'],
            ['nombre' => 'Laura Fernández', 'email' => 'laura.fernandez@example.com'],
            ['nombre' => 'Diego Sánchez', 'email' => 'diego.sanchez@example.com'],
            ['nombre' => 'Sofía Torres', 'email' => 'sofia.torres@example.com'],
        ];

        foreach ($jugadores as $jugador) {
            User::create([
                'nombre' => $jugador['nombre'],
                'email' => $jugador['email'],
                'password' => Hash::make('password123'),
                'rol' => 'jugador',
            ]);
        }
    }
}
