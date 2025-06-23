<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CompanyAgendaColorFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => $this->faker->company,
            'color' => '#E5DEFF',
        ];
    }
}
