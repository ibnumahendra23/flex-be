<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Log;

abstract class TestCase extends BaseTestCase
{
    protected function authenticate()
    {
        $user = User::latest()->first();
        $response = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'Password123_',
            'remember_me' => true,
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'result' => ['token', 'expires_at', 'acc']
            ]);

        return $response->json('result.token');
    }

    protected function adminAuthenticate()
    {
        $response = $this->postJson('/api/login', [
            'email' => 'ibnumahendra23@gmail.com',
            'password' => 'Password123_',
            'remember_me' => true,
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'result' => ['token', 'expires_at', 'acc']
            ]);

        return $response->json('result.token');
    }

    public function create_intent_stripe()
    {
        $token = $this->authenticate();

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/setting/intent', []);

        $response->assertStatus(200);
        return $response->json('result.client_secret');
    }
}
