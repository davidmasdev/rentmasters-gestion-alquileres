<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        
        // Usuario creado con factory de forma aleatoria
        /*User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'NIF' => '00000000A'
        ]);*/

        // Llama al seeder de usuario --> crea usuario Jesús y 10 aleatorios
        $this->call(UserSeeder::class);
    }
}
