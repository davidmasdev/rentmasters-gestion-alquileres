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

        for ($i = 1; $i <= 20; $i++) {
            $ownerId = rand(2, 6); // Owner IDs (2-6)

            DB::table('properties')->insert([
                'id' => $i,
                'user_id' => $ownerId,
                'title' => $types[array_rand($types)] . ' in ' . $cities[array_rand($cities)],
                'description' => 'A cozy property with all necessary amenities.',
                'address' => 'Example Street ' . $i . ', ' . $cities[array_rand($cities)],
                'price' => rand(50, 200) + (rand(0, 99) / 100),
                'meters' => rand(30, 200) + (rand(0, 9) / 10),
                'rooms' => rand(1, 5),
                'bathrooms' => rand(1, 3),
                'available' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
