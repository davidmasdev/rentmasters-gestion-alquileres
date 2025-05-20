<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PropertyTableSeeder extends Seeder
{
    public function run()
    {
        // Delete existing data from the table
        DB::table('properties')->delete();

        $types = ['Apartment', 'House', 'Villa', 'Penthouse', 'Chalet'];
        $cities = ['Madrid', 'Barcelona', 'Valencia', 'Seville', 'Bilbao', 'Malaga'];

        $defaultImages = [
            'properties/valla.jpg',
            'properties/moto.jpg',
            'properties/coches.jpg'
        ];

        for ($i = 1; $i <= 20; $i++) {
            $images = [];

            //$numImages = rand(1,3);

            $selectedImages = collect($defaultImages)->shuffle()->take(1)->values()->all();

            DB::table('properties')->insert([
                // Eliminar la inserción manual de 'id'
                'user_id' => rand(1, 6), // Ajustar rango de IDs de usuario según tu base de datos
                'title' => $types[array_rand($types)] . ' in ' . $cities[array_rand($cities)],
                'description' => 'A cozy property with all necessary amenities.',
                'address' => 'Example Street ' . $i . ', ' . $cities[array_rand($cities)],
                'price' => rand(50, 200) + (rand(0, 99) / 100),
                'meters' => rand(30, 200) + (rand(0, 9) / 10),
                'rooms' => rand(1, 5),
                'bathrooms' => rand(1, 3),
                'available' => true,
                'images' => json_encode($selectedImages),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}