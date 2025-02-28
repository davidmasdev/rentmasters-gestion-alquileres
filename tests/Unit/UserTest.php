<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

class UserTest extends TestCase
{
    use RefreshDatabase;

    public function test_se_puede_crear_un_usuario()
    {
        $role = Role::factory()->create(['name' => 'User']);

        $user = User::factory()->create([
            'name' => 'Juan Pérez',
            'email' => 'juan@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $role->id,
            'NIF' => '12345678A',
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'juan@example.com',
            'role_id' => $role->id,
            'NIF' => '12345678A',
        ]);
    }

    public function test_no_se_puede_crear_un_usuario_sin_email()
    {
        $this->expectException(\Illuminate\Database\QueryException::class);

        User::factory()->create([
            'email' => null, // Esto debería fallar
        ]);
    }

    public function test_no_se_puede_crear_un_usuario_con_email_duplicado()
    {
        $user = User::factory()->create(['email' => 'duplicado@example.com']);

        $this->expectException(\Illuminate\Database\QueryException::class);

        User::factory()->create(['email' => 'duplicado@example.com']);
    }

    public function test_se_puede_actualizar_un_usuario()
    {
        $user = User::factory()->create();

        $user->update(['name' => 'Nuevo Nombre']);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Nuevo Nombre',
        ]);
    }

    public function test_se_puede_eliminar_un_usuario()
    {
        $user = User::factory()->create();

        $user->delete();

        $this->assertDatabaseMissing('users', [
            'id' => $user->id,
        ]);
    }
}

