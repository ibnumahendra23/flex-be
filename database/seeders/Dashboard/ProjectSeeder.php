<?php

namespace Database\Seeders\Dashboard;

use App\Models\Dashboard\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        Project::factory()->count(10)->create();
    }
}
