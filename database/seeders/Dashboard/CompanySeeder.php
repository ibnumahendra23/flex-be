<?php

namespace Database\Seeders\Dashboard;

use App\Models\Dashboard\Company;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Company::factory()->count(10)->create();
    }
}
