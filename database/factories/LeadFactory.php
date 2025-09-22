<?php

namespace Database\Factories;

use App\Models\Lead;
use App\Models\LeadAddress;
use App\Enums\LeadStatusEnum;
use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\Factory;

class LeadFactory extends Factory
{
    protected $model = Lead::class;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'source' => 'website',
            // 'company_id' => Company::pluck('id')->random(),
            // 'status' => fake()->randomElement(LeadStatusEnum::values()),
        ];
    }

    public function configure()
    {
        return $this->afterCreating(function (Lead $lead) {
            $lead->address()->create([
                'street' => fake()->streetAddress(),
                'postal_code' => fake()->postcode(),
                'house_number' => fake()->buildingNumber(),
                'house_number_addition' => fake()->optional()->bothify('?#'),
                'city' => fake()->city(),
                'province' => fake()->state(),
            ]);
        });
    }
}
