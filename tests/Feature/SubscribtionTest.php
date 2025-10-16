<?php

namespace Tests\Feature;

use App\Models\PackageItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Http;
use Stripe\StripeClient;
use Tests\TestCase;

class SubscribtionTest extends TestCase
{
    // public function test_add_a_new_payment_method(): void
    // {
    //     Http::fake([
    //         'api.stripe.com/v1/payment_methods' => Http::response([
    //             'id' => 'pm_card_visa',
    //             'type' => 'card',
    //             'card' => [
    //                 'brand' => 'Visa',
    //                 'last4' => '4242',
    //             ],
    //         ], 200),
    //     ]);
    //     $token = $this->authenticate();
    //     $intent = $user->createSetupIntent();

    //     $response = $this->withHeaders([
    //         'Authorization' => 'Bearer ' . $token,
    //     ])->putJson('/api/setting/payment', [
    //         'card_number' => '4242424242424242',
    //         'exp_month' => '12',
    //         'exp_year' => '2025',
    //         'cvc' => '123',
    //     ]);

    //     $response->assertStatus(200);
    // }

    /**
     * A basic feature test example.
     */
    // public function test_company_update_package(): void
    // {
    //     $token = $this->authenticate();
    //     $packageItem = PackageItem::get()->first();

    //     $payload = [
    //         'package_item_id' => $packageItem->id,
    //     ];

    //     $response = $this->withHeaders([
    //         'Authorization' => 'Bearer ' . $token,
    //     ])->putJson('/api/setting/package', $payload);

    //     $response->assertStatus(200);
    // }

    // public function test_company_active_trial(): void
    // {
    //     $token = $this->authenticate();

    //     $response = $this->withHeaders([
    //         'Authorization' => 'Bearer ' . $token,
    //     ])->postJson('/api/setting/package', []);

    //     $response->assertStatus(200);
    // }
}
