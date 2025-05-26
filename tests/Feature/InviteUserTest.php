<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\CompanyTeam;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class InviteUserTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_invite_user_to_company(): void
    {
        $user = User::factory()->create();
        $company = Company::factory()->create();
        $company->users()->attach($user->id, ['is_main' => true]);
        $team = CompanyTeam::factory()->create(['company_id' => $company->id]);

        Sanctum::actingAs($user);

        $payload = [
            'name' => 'Invited User',
            'email' => 'invite@example.com',
            'phone' => '+123456789',
            'team_id' => $team->id,
        ];

        $response = $this->postJson('/api/setting/company/invite', $payload);

        $response->assertStatus(200);
        $this->assertDatabaseHas('company_invitations', [
            'company_id' => $company->id,
            'email' => 'invite@example.com',
            'team_id' => $team->id,
        ]);
    }
}
