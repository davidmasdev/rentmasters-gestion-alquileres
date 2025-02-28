<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PropertyTest extends TestCase
{
    use RefreshDatabase; // Limpia la base de datos antes de cada prueba

    /** @test */
    public function se_puede_crear_una_propiedad_correctamente()
    {
        // Crear un usuario
        $user = User::factory()->create();

        // Crear una propiedad
        $property = Property::factory()->create([
            'user_id' => $user->id,
            'title' => 'Casa en la playa',
            'description' => 'Una hermosa casa con vista al mar.',
            'address' => '123 Calle Falsa, Miami',
            'price' => 250000.50,
            'meters' => 120.5,
            'rooms' => 3,
            'bathrooms' => 2,
            'available' => true,
        ]);

        // Verificar que la propiedad está en la base de datos
        $this->assertDatabaseHas('properties', [
            'title' => 'Casa en la playa',
            'address' => '123 Calle Falsa, Miami',
            'price' => 250000.50,
            'meters' => 120.5,
            'rooms' => 3,
            'bathrooms' => 2,
            'available' => true,
        ]);
    }
}

