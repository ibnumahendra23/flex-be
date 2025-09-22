<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\CompanySeeder;
use Database\Seeders\ProjectSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            PermissionSeeder::class,
            FeatureSeeder::class,
            // FeaturePackageSeeder::class,
            UserSeeder::class,
            LanguageLineSeeder::class,
            // ProjectSeeder::class,
            WorkDaySeeder::class,
            CommunityGroupSeeder::class,
        ]);
    }
}
