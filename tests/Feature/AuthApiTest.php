<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Faker\Factory as Faker;
use Str;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    // use RefreshDatabase;

    public function test_register_with_valid_data()
    {
        $faker = Faker::create();

        $payload = [
            'name' => $faker->name,
            'email' => $faker->unique()->safeEmail,
            'phone' => $faker->unique()->phoneNumber,
            'password' => 'Password123_',
            'password_confirmation' => 'Password123_',
            'language' => 'nl',
        ];

        $response = $this->postJson('/api/register', $payload);

        $response->assertStatus(200);
    }



    public function test_login_with_valid_data()
    {
        $user = User::latest()->first();

        $response = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'Password123_',
            'remember_me' => true,
        ]);

        $response->assertStatus(200);
    }

    public function test_login_with_invalid_data()
    {
        $response = $this->postJson('/api/login', [
            'email' => 'company1@gmail.com',
            'password' => 'Password123',
            'remember_me' => true,
        ]);

        $response->assertStatus(401);
    }

    public function test_verify_email()
    {
        $token = $this->authenticate();
        $user = User::latest()->first();

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->putJson('/api/profile/email', [
            'email_verification_code' => $user->email_verification_code
        ]);

        $response->assertStatus(200);
    }

    public function test_create_company_with_valid_data()
    {
        $token = $this->authenticate();
        $user = User::latest()->first();

        $payload = [
            'name' => 'VOC Kompeni',
            'description' => 'Kompeni paling jos',
            'email' => $user->email, // random biar unique
            'phone' => '+1-847-' . rand(1000000, 9999999),
            'vat_number' => Str::random(11),
            'kvk_number' => Str::random(11),
            'website' => 'https://www.example.com',
            'address' => [
                'street' => 'Jl. Mawar No. 123',
                'postal_code' => '12345',
                'house_number' => '123',
                'house_number_addition' => 'A',
                'city' => 'Jakarta',
                'province' => 'DKI Jakarta',
            ],
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/setting/company', $payload);

        $response->assertStatus(200);
    }
    public function test_profile_with_valid_token()
    {
        $token = $this->authenticate();

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/profile');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'result' => [
                    'user_id',
                    'name',
                    'email',
                    'phone',
                    'language',
                    'has_verified_email',
                    'status_subscription',
                    'role'
                ]
            ]);
    }

    public function test_show_company()
    {
        $token = $this->authenticate();

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/setting/company');

        $response->assertStatus(200);
    }
}
