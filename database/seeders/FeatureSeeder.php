<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Feature;

class FeatureSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $features = [
            ['key' => 'dashboard', 'name' => 'Dashboard', 'category' => 'general'],
            ['key' => 'leads', 'name' => 'Lead overview', 'category' => 'lead'],
            // ['key' => 'leads_automatic', 'name' => 'Automatic lead integration', 'category' => 'lead'],
            // ['key' => 'leads_profile', 'name' => 'Lead profile', 'category' => 'lead'],
            // ['key' => 'leads_woz', 'name' => 'WOZ Information', 'category' => 'lead'],
            ['key' => 'pipeline', 'name' => 'Pipeline', 'category' => 'pipeline'],
            ['key' => 'appointments', 'name' => 'Planning', 'category' => 'appointment'],
            ['key' => 'appointment_day_planning', 'name' => 'Day planning', 'category' => 'appointment'],

            // ['key' => 'appointment_route', 'name' => 'Route optimization', 'category' => 'appointment'],
            // ['key' => 'appointment_worklist', 'name' => 'PDF Worklist', 'category' => 'appointment'],
            // ['key' => 'ai_photo', 'name' => 'AI Photo processing', 'category' => 'general'],
            // ['key' => 'employees', 'name' => 'Employees', 'category' => 'employees'],
            ['key' => 'quotes', 'name' => 'Offers', 'category' => 'verkoop'],
            ['key' => 'agreements', 'name' => 'Employment agreements', 'category' => 'verkoop'],
            ['key' => 'invoices', 'name' => 'Invoices', 'category' => 'verkoop'],
            ['key' => 'expenses', 'name' => 'Costs', 'category' => 'verkoop'],
            ['key' => 'products', 'name' => 'Products', 'category' => 'verkoop'],

            ['key' => 'projects', 'name' => 'Projects', 'category' => 'project'],
            ['key' => 'project_calculator', 'name' => 'Calculator', 'category' => 'project'],

            ['key' => 'partners', 'name' => 'Partners', 'category' => 'partners'],

            // ['key' => 'reputation', 'name' => 'Reputation management', 'category' => 'reputation'],
            ['key' => 'request_idea', 'name' => 'Request Idee', 'category' => 'support'],
            // ['key' => 'community', 'name' => 'Community', 'category' => 'community'],
            ['key' => 'support', 'name' => 'Support', 'category' => 'support'],
            ['key' => 'faq', 'name' => 'FAQ', 'category' => 'support'],
        ];

        foreach ($features as $feature) {
            Feature::firstOrCreate(
                ['key' => $feature['key']],
                ['name' => $feature['name'], 'category' => $feature['category']]
            );
        }
    }
}
