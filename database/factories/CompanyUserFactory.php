<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Enums\CompanyUserStatusEnum;

class CompanyUserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'id' => STR::uuid(),
            'status' => $this->faker->randomElement(CompanyUserStatusEnum::values()),
            'is_owner' => false,
            'is_main' => false,
            'joined_at' => now(),
        ];
    }
}
