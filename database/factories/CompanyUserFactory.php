<?php

namespace Database\Factories;

use App\Models\CompanyUser;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CompanyUserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'id' => STR::uuid(),
            'status' => $this->faker->randomElement(['invited', 'active', 'suspended', 'inactive']),
            'is_owner' => false,
            'is_main' => false,
            'joined_at' => now(),
        ];
    }
}
