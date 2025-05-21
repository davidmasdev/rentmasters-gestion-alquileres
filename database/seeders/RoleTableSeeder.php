<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleTableSeeder extends Seeder
{
    public function run()
    {
        // Delete existing data from the table
        DB::table('roles')->delete();

        // Add entries to this table
        DB::table('roles')->insert([
            ['id' => 1, 'name' => 'Admin'],
            ['id' => 2, 'name' => 'Propietario'],
            ['id' => 3, 'name' => 'Cliente'],
        ]);
    }
}
