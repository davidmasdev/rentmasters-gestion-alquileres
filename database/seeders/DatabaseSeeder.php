<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call(RoleTableSeeder::class);
        $this->command->info('Role table seeded!');

        $this->call(UserTableSeeder::class);
        $this->command->info('User table seeded!');

        $this->call(PropertyTableSeeder::class);
        $this->command->info('Property table seeded!');

        $this->call(RentsTableSeeder::class);
        $this->command->info('Rental table seeded!');
        
        $this->call(ReviewsTableSeeder::class);
        $this->command->info('Reviews table seeded!');

        $this->call(TestUsersSeeder::class);
        $this->command->info('Test users created!');

    }
}
