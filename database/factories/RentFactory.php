<?php

namespace Database\Factories;

use App\Models\Rent;
use App\Models\User;
use App\Models\Property;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class RentFactory extends Factory
{
    protected $model = Rent::class;

    public function definition(): array
    {
        $entryDate = Carbon::today()->addDays($this->faker->numberBetween(1, 30));
        $exitDate = (clone $entryDate)->addDays($this->faker->numberBetween(1, 15));
        $days = $entryDate->diffInDays($exitDate);
        $pricePerDay = $this->faker->randomFloat(2, 50, 500);
        $totalPrice = $days * $pricePerDay;

        return [
            'user_id' => User::factory(),
            'property_id' => Property::factory(),
            'entryDate' => $entryDate,
            'exitDate' => $exitDate,
            'days' => $days,
            'total_price' => $totalPrice,
            'status' => $this->faker->randomElement(['pending', 'confirmed', 'cancelled']),
        ];
    }
}
