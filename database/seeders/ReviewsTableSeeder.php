<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReviewsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing records
        DB::table('reviews')->truncate();

        // Sample reviews data
        $reviews = [
            [
                'user_id' => 1, // User identifier
                'property_id' => 1, // Property identifier
                'comment' => 'Excelente apartamento, localización perfecta y muy bien equipado.',
                'rating' => 4.8,
                'date' => Carbon::now()->subDays(5)
            ],
            [
                'user_id' => 2,
                'property_id' => 2, 
                'comment' => 'Buena propiedad, pero necesita algunas pequeñas mejoras.',
                'rating' => 3.5,
                'date' => Carbon::now()->subDays(12)
            ],
            [
                'user_id' => 3,
                'property_id' => 3,
                'comment' => 'Un increíble lugar, supera todas las expectativas. Totalmente recomendado.',
                'rating' => 5.0,
                'date' => Carbon::now()->subDays(3)
            ],
            [
                'user_id' => 4,
                'property_id' => 4,
                'comment' => 'Buena localización, pero el mantenimiento podría mejorar.',
                'rating' => 2.7,
                'date' => Carbon::now()->subDays(20)
            ],
            [
                'user_id' => 5,
                'property_id' => 5,
                'comment' => 'Muy buena experiencia, sin duda volvería a alquilar.',
                'rating' => 4.5,
                'date' => Carbon::now()->subDays(8)
            ]
        ];

        // Insert the reviews
        DB::table('reviews')->insert($reviews);
    }
}