<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Rent;
use App\Models\User;
use App\Models\Property;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;

class RentTest extends TestCase
{
    use RefreshDatabase;

    public function test_se_puede_crear_una_renta()
    {
        $user = User::factory()->create();
        $property = Property::factory()->create();
        $entryDate = Carbon::today()->addDays(5);
        $exitDate = Carbon::today()->addDays(10);
        $days = $entryDate->diffInDays($exitDate);
        $totalPrice = $days * 100; // Simulación de precio por día

        $rent = Rent::factory()->create([
            'user_id' => $user->id,
            'property_id' => $property->id,
            'entryDate' => $entryDate,
            'exitDate' => $exitDate,
            'days' => $days,
            'total_price' => $totalPrice,
            'status' => 'confirmed',
        ]);

        $this->assertDatabaseHas('rents', [
            'user_id' => $user->id,
            'property_id' => $property->id,
            'days' => $days,
            'status' => 'confirmed',
        ]);
    }

    public function test_no_se_puede_crear_una_renta_sin_usuario()
    {
        $property = Property::factory()->create();

        $this->expectException(\Illuminate\Database\QueryException::class);

        Rent::factory()->create([
            'user_id' => null, // Esto debería fallar
            'property_id' => $property->id,
        ]);
    }

    public function test_no_se_puede_crear_una_renta_sin_propiedad()
    {
        $user = User::factory()->create();

        $this->expectException(\Illuminate\Database\QueryException::class);

        Rent::factory()->create([
            'user_id' => $user->id,
            'property_id' => null, // Esto debería fallar
        ]);
    }

    public function test_se_puede_cancelar_una_renta()
    {
        $rent = Rent::factory()->create(['status' => 'confirmed']);

        $rent->update(['status' => 'cancelled']);

        $this->assertDatabaseHas('rents', [
            'id' => $rent->id,
            'status' => 'cancelled',
        ]);
    }
}

