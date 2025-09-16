<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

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
                'result' => ['token', 'expires_at', 'has_main_company']
            ]);

        return $response->json('result.token');
    }
}
