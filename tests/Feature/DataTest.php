<?php

namespace Tests\Feature;

use App\Enums\InvoiceStatusEnum;
use App\Models\Agreement;
use App\Models\FaqCategory;
use App\Models\Invoice;
use App\Models\Lead;
use App\Models\Quote;
use App\Models\RequestFeature;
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
    public function test_get_all_leads(): void
    {
        $token = $this->authenticate();
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/lead');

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

    public function test_get_all_quotes(): void
    {
        $token = $this->authenticate();
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/quotes');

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

    public function test_get_all_agreements(): void
    {
        $token = $this->authenticate();
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/agreements');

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

    public function test_get_all_invoices(): void
    {
        $token = $this->authenticate();
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/invoices');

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

    public function test_get_all_costs(): void
    {
        $token = $this->authenticate();
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/costs');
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

    public function test_get_all_projects(): void
    {
        $token = $this->authenticate();
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/projects');

        $response->assertStatus(200);
    }

    public function test_add_new_calculator(): void
    {
        $token = $this->authenticate();
        $payload = [
            'title' => 'Proyek Pembangunan Rumah',
            'description' => 'Kalkulasi biaya pembangunan rumah sederhana',
            'date' => '2025-09-29',
            'type' => 'plat',
            'complexity' => 'simple',
            'area' => 120,
            'vat_amount' => 10,
            'profit_margin' => 15,
            'total_amount' => 250000000,
            'materials' => [
                [
                    'material' => 'Semen',
                    'unit' => 'm2',
                    'quantity' => 50,
                    'price_per_unit' => 75000,
                    'total_price' => 3750000,
                ],
                [
                    'material' => 'Pasir',
                    'unit' => 'm2',
                    'quantity' => 20,
                    'price_per_unit' => 300000,
                    'total_price' => 6000000,
                ]
            ],
            'material_rates' => [
                [
                    'material' => 'Excavator',
                    'price_per_day' => 2500000,
                    'days' => 3,
                    'total_price' => 7500000,
                ],
                [
                    'material' => 'Crane',
                    'price_per_day' => 4000000,
                    'days' => 2,
                    'total_price' => 8000000,
                ]
            ],
            'others' => [
                [
                    'description' => 'Biaya perizinan',
                    'costs' => 2000000,
                ],
                [
                    'description' => 'Biaya kebersihan',
                    'costs' => 500000,
                ]
            ]
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/calculator', $payload);

        $response->assertStatus(200);
    }


    public function test_get_all_calculators(): void
    {
        $token = $this->authenticate();
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/calculator');
    }

    public function test_add_new_feature_request(): void
    {
        $token = $this->authenticate();
        $payload = [
            'title' => 'feature request android',
            'description' => 'ini deskripsinya',
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/staff/request-feature', $payload);

        $response->assertStatus(200);
    }

    public function test_get_all_feature_requests(): void
    {
        $token = $this->authenticate();
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/staff/request-feature');
    }
    public function test_add_new_feature_request_comment(): void
    {
        $token = $this->authenticate();
        $featureRequest = RequestFeature::latest()->first();
        $featureRequestId = $featureRequest->id;
        $payload = [
            'comment' => 'comment android',
        ];
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson("/api/staff/request-feature/{$featureRequestId}/comments", $payload);

        $response->assertStatus(200);
    }

    public function test_get_all_feature_request_comments(): void
    {
        $token = $this->authenticate();
        $featureRequest = RequestFeature::latest()->first();
        $featureRequestId = $featureRequest->id;

        // Corrected the URL by using single quotes
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson("/api/staff/request-feature/{$featureRequestId}/comments");

        $response->assertStatus(200);
    }


    public function test_add_new_category_faq(): void
    {
        $token = $this->adminAuthenticate();
        $payload = [
            'name' => 'Facturatie' . rand(1, 1000000),
        ];
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/admin/faq/categories', $payload);

        $response->assertStatus(200);
    }

    public function test_add_new_faq(): void
    {
        $token = $this->adminAuthenticate();
        $categoryFaq = FaqCategory::latest()->first();
        $categoryFaqId = $categoryFaq->id;
        $payload = [
            'category_id' => $categoryFaqId,
            'question' => 'How to create a new invoice?',
            'answer' => 'You can create a new invoice by clicking the "Create Invoice" button.',
            'status' => 'published',
            'type' => 'text',
        ];
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/admin/faq', $payload);

        $response->assertStatus(200);
    }

    public function test_get_all_category_faq(): void
    {
        $token = $this->authenticate();
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/staff/faq/categories');

        $response->assertStatus(200);
    }

    public function test_get_all_faq(): void
    {
        $token = $this->authenticate();
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/staff/faq');

        $response->assertStatus(200);
    }

    public function test_add_new_partner(): void
    {
        $token = $this->adminAuthenticate();

        $payload = [
            'name' => 'Marketing Bureau XYZ',
            'description' => 'ini deskripsi',
            'status' => 'active',
            'website' => 'www.xxx.com',
            'phone' => '+620987432987',
            'benefits' => [
                [
                    'name' => 'benefit 1',
                ],
                [
                    'name' => 'benefit 2',
                ],
            ],
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/admin/partners', $payload);

        $response->assertStatus(200);
    }

    public function test_get_all_partners(): void
    {
        $token = $this->adminAuthenticate();
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/admin/partners');
        $response->assertStatus(200);
    }

    public function test_add_new_support_ticket(): void
    {
        $token = $this->authenticate();
        $payload = [
            'subject' => 'subject android',
            'message' => 'ini deskripsi',
            'category' => 'technical',
            'priority' => 'low',
            'tags' => ['tag 1', 'tag 2'],
        ];
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/staff/supports', $payload);
        $response->assertStatus(200);
    }
    public function test_get_all_support_tickets(): void
    {
        $token = $this->authenticate();
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/staff/supports');
        $response->assertStatus(200);
    }
}
