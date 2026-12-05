<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Order matters: reviews need listings and users to exist first.
        $this->call([
            CategorySeeder::class,
            ListingSeeder::class,
            UserSeeder::class,
            ReviewSeeder::class,
        ]);
    }
}
