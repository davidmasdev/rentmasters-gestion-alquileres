<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserTableSeeder extends Seeder
{
    public function run()
    {
        // Delete existing data from the table
        DB::table('users')->delete();

        // Add an admin with multiple roles
        DB::table('users')->insert([
            'email' => 'admin@company.com',
            'name' => 'Carlos Fernández',
            'NIF' => '12345678A',
            'phone' => '+34 600123456',
            'address' => 'Calle Mayor, 10, Madrid',
            'country' => 'España',
            'password' => Hash::make('AdminSecure123!'),
            'roles' => json_encode([1, 2]), // Admin and Owner roles
        ]);

        $owners = [
            ['Luis Gómez', 'luis.gomez@example.com', '34567892B', '+34 610234567', 'Avenida de Andalucía, 15, Sevilla'],
            ['Ana López', 'ana.lopez@example.com', '45678923C', '+34 620345678', 'Paseo de Gracia, 22, Barcelona'],
            ['Javier Torres', 'javier.torres@example.com', '56789234D', '+34 630456789', 'Calle Serrano, 18, Madrid'],
            ['María Sánchez', 'maria.sanchez@example.com', '67892345E', '+34 640567890', 'Gran Vía, 5, Valencia'],
            ['David Martínez', 'david.martinez@example.com', '78923456F', '+34 650678901', 'Rambla Catalunya, 30, Barcelona']
        ];

        // Insert owners
        foreach ($owners as $owner) {
            DB::table('users')->insert([
                'email' => $owner[1],
                'name' => $owner[0],
                'NIF' => $owner[2],
                'phone' => $owner[3],
                'address' => $owner[4],
                'country' => 'Spain',
                'password' => Hash::make('OwnerPass!' . random_int(100, 999)),
                'roles' => json_encode([2]), // Owner role
            ]);
        }

        $clients = [
            ['João Pereira', 'joao.pereira@example.pt', '90123456G', '+351 920123456', 'Rua Augusta, 50, Lisboa', 'Portugal'],
            ['Elena Ruiz', 'elena.ruiz@example.com', '01234567H', '+34 660123457', 'Calle Larios, 8, Málaga', 'España'],
            ['Miguel Costa', 'miguel.costa@example.pt', '12345678I', '+351 930234567', 'Avenida da Liberdade, 12, Oporto', 'Portugal'],
            ['Lucía Vega', 'lucia.vega@example.com', '23456789J', '+34 670234568', 'Calle Alfonso X, 45, Murcia', 'España'],
            ['Santiago Díaz', 'santiago.diaz@example.com', '34567890K', '+34 680345678', 'Paseo Colón, 33, San Sebastián', 'España'],
            ['Patricia Nunes', 'patricia.nunes@example.pt', '45678901L', '+351 940456789', 'Rua de Santa Catarina, 20, Braga', 'Portugal'],
            ['Hugo Romero', 'hugo.romero@example.com', '56789012M', '+34 690567890', 'Avenida Constitución, 9, Alicante', 'España'],
            ['Clara Mendes', 'clara.mendes@example.pt', '67890123N', '+351 950678901', 'Rua das Flores, 14, Coimbra', 'Portugal'],
            ['Fernando Alonso', 'fernando.alonso@example.com', '78901234O', '+34 600789012', 'Calle Princesa, 28, Zaragoza', 'España'],
            ['Sofía Herrera', 'sofia.herrera@example.com', '89012345P', '+34 610890123', 'Calle Velázquez, 13, Granada', 'España'],
        ];

        // Insert clients
        foreach ($clients as $index => $client) {
            // Some clients will have multiple roles for variety
            $roles = $index % 3 == 0 
                ? json_encode([3, 2]) // Client and Owner 
                : json_encode([3]); // Just Client

            DB::table('users')->insert([
                'email' => $client[1],
                'name' => $client[0],
                'NIF' => $client[2],
                'phone' => $client[3],
                'address' => $client[4],
                'country' => $client[5],
                'password' => Hash::make('ClientPass!' . random_int(100, 999)),
                'roles' => $roles,
            ]);
        }
    }
}