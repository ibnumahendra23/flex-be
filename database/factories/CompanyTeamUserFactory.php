<?php

namespace Database\Factories;

use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CompanyTeamUserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'id' => Str::uuid(),
        ];
    }
}
