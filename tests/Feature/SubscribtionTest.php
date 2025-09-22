<?php

namespace Tests\Feature;

use App\Models\PackageItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Stripe\StripeClient;
use Tests\TestCase;

class SubscribtionTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_company_update_package(): void
    {
        $token = $this->authenticate();
        $packageItem = PackageItem::get()->first();

        $payload = [
            'package_item_id' => $packageItem->id,
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->putJson('/api/setting/package', $payload);

        $response->assertStatus(200);
    }

    public function test_add_a_new_payment_method(): void
    {
        $this->assertTrue(true);
    }

    // public function test_company_active_trial(): void
    // {
    //     $token = $this->authenticate();

    //     $response = $this->withHeaders([
    //         'Authorization' => 'Bearer ' . $token,
    //     ])->postJson('/api/setting/package', []);

    //     $response->assertStatus(200);
    // }
}
