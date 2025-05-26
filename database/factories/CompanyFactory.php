<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;


class CompanyFactory extends Factory
{
    public function definition(): array
    {
        return [
            'id' => Str::uuid(),
            'name' => $this->faker->company,
            'description' => $this->faker->catchPhrase,
            'vat_number' => $this->faker->bothify('NL#########B##'),
            'kvk_number' => $this->faker->numerify('########'),
            'phone' => $this->faker->phoneNumber,
            'email' => $this->faker->companyEmail,
            'website' => $this->faker->url,
            'logo_url' => $this->faker->imageUrl(),
            'logo_public_id' => $this->faker->uuid,
            'status' => $this->faker->randomElement(['active', 'inactive', 'suspended', 'archived']),
        ];
    }
}
