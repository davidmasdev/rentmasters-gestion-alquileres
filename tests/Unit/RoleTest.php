<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;

class RoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_se_puede_crear_un_rol()
    {
        $role = Role::factory()->create([
            'name' => 'Admin',
        ]);

        $this->assertDatabaseHas('roles', [
            'name' => 'Admin',
        ]);
    }

    public function test_no_se_puede_crear_un_rol_sin_nombre()
    {
        $this->expectException(\Illuminate\Database\QueryException::class);

        Role::factory()->create([
            'name' => null, // Esto debería fallar
        ]);
    }

    public function test_se_puede_actualizar_un_rol()
    {
        $role = Role::factory()->create(['name' => 'User']);

        $role->update(['name' => 'Super Admin']);

        $this->assertDatabaseHas('roles', [
            'id' => $role->id,
            'name' => 'Super Admin',
        ]);
    }

    public function test_se_puede_eliminar_un_rol()
    {
        $role = Role::factory()->create();

        $role->delete();

        $this->assertDatabaseMissing('roles', [
            'id' => $role->id,
        ]);
    }
}

