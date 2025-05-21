<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class TestUsersSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@test.com',
            'password' => Hash::make('admin123'),
            'NIF' => '00000001A',
            'roles' => json_encode([1]),
        ]);

        // Propietario
        User::create([
            'name' => 'Propietario User',
            'email' => 'owner@test.com',
            'password' => Hash::make('owner123'),
            'NIF' => '00000002B',
            'roles' => json_encode([2]),
        ]);

        // Usuario normal
        User::create([
            'name' => 'Cliente User',
            'email' => 'user@test.com',
            'password' => Hash::make('user123'),
            'NIF' => '00000003C',
            'roles' => json_encode([3]),
        ]);
    }
}
