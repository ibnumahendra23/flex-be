<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Faker\Factory as FakerFactory;


class CompanyAddressFactory extends Factory
{

    public function definition(): array
    {
        $faker = FakerFactory::create('nl_NL');

        return [
            'street' => $faker->streetAddress,
            'postal_code' => $faker->postcode,
            'house_number' => $faker->buildingNumber,
            'house_number_addition' => $faker->optional()->word,
            'city' => $faker->city,
            'province' => $faker->state,
        ];
    }
}
