<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Usuario Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'is_admin' => true,
            'can_create_player_notes' => true,
        ]);

        User::factory()->create([
            'name' => 'Usuario Moderador',
            'email' => 'moderador@example.com',
            'password' => Hash::make('password'),
            'can_create_player_notes' => true,
            'can_create_players' => true,
        ]);

        User::factory()->create([
            'name' => 'Juan Jugador',
            'email' => 'john@example.com',
            'password' => Hash::make('password'),
            'gender' => 'male',
            'age' => 28,
            'sport' => 'Fútbol',
        ]);

        User::factory()->create([
            'name' => 'Juana Jugador',
            'email' => 'jane@example.com',
            'password' => Hash::make('password'),
            'gender' => 'female',
            'age' => 24,
            'sport' => 'Tenis',
        ]);

        User::factory()->create([
            'name' => 'Miguel Jugador',
            'email' => 'mike@example.com',
            'password' => Hash::make('password'),
            'gender' => 'male',
            'age' => 31,
            'sport' => 'Baloncesto',
        ]);
    }
}
