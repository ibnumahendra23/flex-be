<?php

namespace Database\Factories;

use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CompanyTeamFactory extends Factory
{

    public function definition(): array
    {
        return [
            'id' => Str::uuid(),
            'name' => $this->faker->colorName . ' Team',
            'description' => $this->faker->sentence,
            'color' => $this->faker->hexColor,
        ];
    }
}
