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
            $clientId = rand(7, 16); // Client IDs (7-16)
            $propertyId = rand(1, 20); // Property IDs (1-20)
            $days = rand(1, 14);

            // Random dates in the last 6 months and next 6 months
            $startOffset = rand(-180, 180); // Days relative to today
            $checkin_date = now()->addDays($startOffset)->format('Y-m-d');
            $checkout_date = now()->addDays($startOffset + $days)->format('Y-m-d');

            // Calculate total price based on property night price
            $nightPrice = DB::table('properties')->where('id', $propertyId)->value('price');
            $totalPrice = $nightPrice * $days;

            DB::table('rents')->insert([
                'id' => $i,
                'user_id' => $clientId,
                'property_id' => $propertyId,
                'entryDate' => $checkin_date,
                'exitDate' => $checkout_date,
                'days' => $days,
                'total_price' => $totalPrice,
                'status' => $startOffset < 0 ? 'Completed' : ($startOffset < 30 ? 'Confirmed' : 'Pending'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
