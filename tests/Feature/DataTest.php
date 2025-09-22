<?php

namespace Tests\Feature;

use App\Enums\InvoiceStatusEnum;
use App\Models\Agreement;
use App\Models\Invoice;
use App\Models\Lead;
use App\Models\Quote;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Faker\Factory as Faker;

class DataTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_add_new_lead(): void
    {
        $faker = Faker::create();
        $token = $this->authenticate();

        $payload = [
            'name' => $faker->name,
            'email' => $faker->unique()->safeEmail,
            'phone' => $faker->unique()->phoneNumber,
            'address' => [
                'street' => 'Jl. Mawar No. 123',
                'postal_code' => '5151WP',
                'house_number' => '55',
                'house_number_addition' => 'A',
                'city' => 'Jakarta',
                'province' => 'DKI Jakarta',
            ],
            'status' => 'new_lead',
            'source' => 'website',
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/lead', $payload);

        $response->assertStatus(200);
    }

    public function test_add_new_quote(): void
    {
        $token = $this->authenticate();
        $leads = Lead::latest()->limit(1)->pluck('id')->toArray();
        $payload = [
            'leads' => $leads,
            'description' => 'ini deskripsi',
            'notes' => 'ini note',
            'planned_start_date' => '2025-09-15 17:10:00',
            'status' => 'sent',
            'vat_amount' => 10,
            'address' => [
                'street' => 'Jl. Mawar No. 1234',
                'postal_code' => '12348',
                'house_number' => '12',
                'house_number_addition' => 'B',
                'city' => 'Pemalang',
                'province' => 'Jawqa Tengah',
            ],
            'items' => [
                [
                    'quantity' => 1,
                    'title' => 'Duck Revision Carbonara',
                    'description' => 'Duck',
                    'unit' => 'xxx',
                    'unit_price' => 12000,
                    'vat_amount' => 10,
                    'total' => 12000,
                ],
                [
                    'quantity' => 1,
                    'title' => 'Custom Item',
                    'description' => 'Heheh Murah',
                    'unit' => 'aaa',
                    'unit_price' => 12000,
                    'vat_amount' => 10,
                    'total' => 12000,
                ],
            ],
            'subtotal' => 12000,
            'discount_amount' => 10,
            'discount_type' => 'percentage',
            'total_amount' => 12000,
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/quotes', $payload);

        $response->assertStatus(200);
    }

    public function test_add_new_agreement(): void
    {
        $token = $this->authenticate();
        $leads = Lead::latest()->limit(1)->pluck('id')->toArray();
        $quotes = Quote::latest()->limit(1)->pluck('id')->toArray();
        $payload = [
            'leads' => $leads,
            'quotes' => $quotes,
            'description' => 'Work 1',
            'description_work' => 'Contract 1',
            'warranty' => 10,
            'start_date' => '2025-07-03',
            'status' => 'concept',
            'general_term_conditions' => 'Hehehe ini adalah data yang ada',
            'address' => [
                'street' => 'Vermeerplantsoen',
                'postal_code' => '5151WP',
                'house_number' => '55',
                'house_number_addition' => '',
                'city' => 'Heusden',
                'province' => 'Noord-Brabant',
            ],
            'subtotal' => 46000,
            'vat_amount' => 0,
            'discount_amount' => 20,
            'discount_type' => 'percentage',
            'total_amount' => 44440,
            'items' => [
                [
                    'quantity' => 5,
                    'unit' => 'piece',
                    'title' => 'Maintenance of central heating boiler',
                    'description' => 'Annual maintenance of central heating system',
                    'unit_price' => 45000,
                    'vat_amount' => 21,
                    'total' => 45000,
                ],
                [
                    'quantity' => 7,
                    'unit' => 'm2',
                    'title' => 'Baterai ABC',
                    'description' => '',
                    'unit_price' => 1000,
                    'vat_amount' => 10,
                    'total' => 1000,
                ],
            ],
            'payment' => [
                'payment_method' => 'cash',
                'total_cash' => 500,
            ],
            'exclusions' => [
                'Fix floor',
                'Stamp',
            ],
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/agreements', $payload);

        $response->assertStatus(200);
    }

    public function test_add_new_invoice(): void
    {
        $token = $this->authenticate();
        $leads = Lead::latest()->limit(1)->pluck('id')->toArray();
        $payload = [
            'leads' => $leads,
            'description' => 'ini deskripsi',
            'notes' => 'ini note',
            'payment_date' => '2025-10-17 17:10:00',
            'expiration_date' => '2025-10-17 17:10:00',
            'status' => InvoiceStatusEnum::CONCEPT->value,
            'vat_amount' => 10,
            'address' => [
                'street' => 'Jl. Mawar No. 1234',
                'postal_code' => '12348',
                'house_number' => '12',
                'house_number_addition' => 'B',
                'city' => 'Pemalang',
                'province' => 'Jawqa Tengah',
            ],
            'items' => [
                [
                    'quantity' => 1,
                    'title' => 'Duck Revision Carbonara',
                    'description' => 'Duck',
                    'unit' => 'xxx',
                    'unit_price' => 12000,
                    'vat_amount' => 10,
                    'total' => 12000,
                ],
                [
                    'quantity' => 1,
                    'title' => 'Custom Item',
                    'description' => 'Heheh Murah',
                    'unit' => 'aaa',
                    'unit_price' => 12000,
                    'vat_amount' => 10,
                    'total' => 12000,
                ],
            ],
            'subtotal' => 12000,
            'discount_amount' => 10,
            'discount_type' => 'percentage',
            'total_amount' => 45000,
            'total_inc_vat' => 12000,
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/invoices', $payload);

        $response->assertStatus(200);
    }

    public function test_add_new_cost(): void
    {
        $token = $this->authenticate();
        $payload = [
            'company' => 'my company',
            'due_date' => '2025-07-04',
            'description' => 'description',
            'type' => 'material',
            'amount' => 12000,
            'percentage' => 10,
            'vat_amount' => 9000,
            'total_amount' => 15000,
            'notes' => 'ini bagian notes',
            'status' => 'concept',
            'tags' => ['variable', 'motor'],
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/costs', $payload);

        $response->assertStatus(200);
    }

    public function test_add_new_project(): void
    {
        $token = $this->authenticate();
        $leads = Lead::latest()->limit(1)->pluck('id')->toArray();
        $quotes = Quote::latest()->limit(1)->pluck('id')->toArray();
        $agreements = Agreement::latest()->limit(1)->pluck('id')->toArray();
        $invoices = Invoice::latest()->limit(1)->pluck('id')->toArray();

        $payload = [
            'name' => 'project android',
            'description' => 'ini deskripsinya',
            'status' => 'active',
            'start_date' => Carbon::now()->format('Y-m-d'),
            'end_date' => Carbon::now()->addDays(30)->format('Y-m-d'),
            'budget' => 12000000,

            'address' => [
                'street' => 'Vermeerplantsoen',
                'postal_code' => '5151WP',
                'house_number' => '55',
                'house_number_addition' => null,
                'city' => 'Heusden',
                'province' => 'Noord-Brabant',
            ],

            'leads' => $leads,
            'quotes' => $quotes,
            'agreements' => $agreements,
            'invoices' => $invoices,

            'materials' => [
                [
                    'description' => 'akrilik',
                    'amount' => 25000,
                ],
            ],

            'transports' => [
                [
                    'description' => 'bus',
                    'amount' => 1500000,
                ],
            ],
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/projects', $payload);

        // $response->dump(); // cek kalau masih 422, lihat error-nya
        $response->assertStatus(200);
    }
}
