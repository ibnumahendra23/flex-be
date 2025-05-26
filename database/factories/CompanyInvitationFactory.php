<?php

namespace Database\Factories;

use App\Models\CompanyInvitation;
use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CompanyInvitationFactory extends Factory
{
    protected $model = CompanyInvitation::class;

    public function definition(): array
    {
        return [
            'id' => Str::uuid(),
            'invited_by' => User::factory(),
            'team_id' => null,
            'company_id' => Company::factory(),
            'email' => $this->faker->unique()->safeEmail,
            'role' => null,
            'accepted_at' => null,
        ];
    }
}
