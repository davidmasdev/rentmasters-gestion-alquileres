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
                'property_id' => 101, // Property identifier
                'comment' => 'Excellent apartment, perfect location and very well equipped.',
                'rating' => 4.8,
                'date' => Carbon::now()->subDays(5)
            ],
            [
                'user_id' => 2,
                'property_id' => 205, 
                'comment' => 'Good property, but needs some minor improvements.',
                'rating' => 3.5,
                'date' => Carbon::now()->subDays(12)
            ],
            [
                'user_id' => 3,
                'property_id' => 302,
                'comment' => 'An incredible place, exceeds all expectations. Totally recommended.',
                'rating' => 5.0,
                'date' => Carbon::now()->subDays(3)
            ],
            [
                'user_id' => 4,
                'property_id' => 155,
                'comment' => 'Correct location, but maintenance could be improved.',
                'rating' => 2.7,
                'date' => Carbon::now()->subDays(20)
            ],
            [
                'user_id' => 5,
                'property_id' => 210,
                'comment' => 'Very good experience, I would definitely rent again.',
                'rating' => 4.5,
                'date' => Carbon::now()->subDays(8)
            ]
        ];

        // Insert the reviews
        DB::table('reviews')->insert($reviews);
    }
}