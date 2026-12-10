<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CategorySeeder::class,
        ]);

        // The demo account has a well-known password and must never be seeded outside local development.
        if (app()->isLocal()) {
            $this->call([
                DemoDataSeeder::class,
            ]);
        }
    }
}
