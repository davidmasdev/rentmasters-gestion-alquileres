<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Usuario concreto
        User::create([
            'name' => 'Jesús',
            'email' => 'jpv49@alu.ua.es',
            'password' => Hash::make('1234'),
            'NIF' => '12345678X',
            'phone' => '123456789',
            'address' => 'Calle Cervantes',
            'country' => 'España',
        ]);
        
        // 10 usuarios aleatorios
        User::factory(10)->create();
    }
}
