<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\Dashboard\RoleSeeder;
use Database\Seeders\Dashboard\CompanySeeder;
use Database\Seeders\Dashboard\ProjectSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
            LanguageLineSeeder::class,
            CompanySeeder::class,
            ProjectSeeder::class,
        ]);
    }
}
