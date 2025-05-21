<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PropertyTableSeeder extends Seeder
{
    public function run()
    {
        // Delete existing data from the table
        DB::table('properties')->delete();

        $types = ['Apartamento', 'Casa', 'Villa', 'Chalet'];
        $cities = ['Madrid', 'Barcelona', 'Valencia', 'Sevilla', 'Bilbao', 'Málaga'];
        
        // Ruta local desde donde se copian las imágenes
        $localImagePath = database_path('images/properties');

        // Nombres base de las imágenes
        $defaultImages = [
            'valla.jpg',
            'moto.jpg',
            'coches.jpg'
        ];

        // Asegurarse de que existe el directorio en storage/app/public/properties
        Storage::disk('public')->makeDirectory('properties');

        for ($i = 1; $i <= 20; $i++) {

            $selected = collect($defaultImages)->shuffle()->first();

            // Ruta origen y destino
            $source = $localImagePath . '/' . $selected;
            $destinationFilename = Str::uuid() . '_' . $selected; // nombre único para evitar colisiones
            $destination = 'properties/' . $destinationFilename;

            // Copiar la imagen al disco 'public'
            if (file_exists($source)) {
                Storage::disk('public')->put($destination, file_get_contents($source));
            }

            DB::table('properties')->insert([
                // Eliminar la inserción manual de 'id'
                'user_id' => rand(1, 6), // Ajustar rango de IDs de usuario según tu base de datos
                'title' => $types[array_rand($types)] . ' en ' . $cities[array_rand($cities)],
                'description' => 'Una propiedad acogedora con todas las comodidades necesarias.',
                'address' => 'Calle Ejemplo ' . $i . ', ' . $cities[array_rand($cities)],
                'price' => rand(50, 200) + (rand(0, 99) / 100),
                'meters' => rand(30, 200) + (rand(0, 9) / 10),
                'rooms' => rand(1, 5),
                'bathrooms' => rand(1, 3),
                'available' => true,
                'images' => json_encode([$destinationFilename]),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}