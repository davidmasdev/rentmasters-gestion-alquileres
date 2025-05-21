<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RentsTableSeeder extends Seeder
{
    public function run()
    {
        // Delete existing data from the table
        DB::table('rents')->delete();

        // Create 30 rentals, some past and some future
        for ($i = 1; $i <= 30; $i++) {
            $clientId = rand(2, 6); // Client IDs (2-6)
            $propertyId = rand(1, 10); // Property IDs (1-10)
            $days = rand(1, 14);
            $guest = rand(1, 10);

            // Random dates in the last 6 months and next 6 months
            $startOffset = rand(-180, 180); // Days relative to today
            $checkin_date = now()->addDays($startOffset)->format('Y-m-d');
            $checkout_date = now()->addDays($startOffset + $days)->format('Y-m-d');

            // Calculate total price based on property night price
            $nightPrice = DB::table('properties')->where('id', $propertyId)->value('price');
            $totalPrice = $nightPrice * $days;

            DB::table('rents')->insert([
                'user_id' => $clientId,
                'property_id' => $propertyId,
                'entryDate' => $checkin_date,
                'exitDate' => $checkout_date,
                'days' => $days,
                'guests' => $guest,
                'total_price' => $totalPrice,
                'status' => $startOffset < 0 ? 'Completado' : ($startOffset < 30 ? 'Confirmado' : 'Pendiente'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
