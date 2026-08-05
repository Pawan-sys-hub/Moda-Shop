<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            ProductSeeder::class,   // creates categories + 90 products
            AdminSeeder::class,     // creates admin user
            SettingsSeeder::class,  // creates default settings row
        ]);
    }
}
