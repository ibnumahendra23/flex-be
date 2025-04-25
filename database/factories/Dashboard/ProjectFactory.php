<?php

namespace Database\Factories\Dashboard;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Enums\ProjectStatusEnum;
use App\Models\Dashboard\Project;

class ProjectFactory extends Factory
{
    protected $model = Project::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph(),
            'status' => $this->faker->randomElement(ProjectStatusEnum::values()),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
