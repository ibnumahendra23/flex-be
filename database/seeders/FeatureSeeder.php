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
            ['key' => 'general', 'name' => 'Dashboard'],
            ['key' => 'leads', 'name' => 'Lead overview'],
            ['key' => 'leads_automatic', 'name' => 'Automatic lead integration'],
            ['key' => 'leads_profile', 'name' => 'Lead profile'],
            ['key' => 'leads_woz', 'name' => 'WOZ Information'],
            ['key' => 'pipeline', 'name' => 'Pipeline'],
            ['key' => 'appointments', 'name' => 'Planning'],
            ['key' => 'appointment_route', 'name' => 'Route optimization'],
            ['key' => 'appointment_worklist', 'name' => 'PDF Worklist'],
            ['key' => 'appointment_day_planning', 'name' => 'Day planning'],
            ['key' => 'ai_photo', 'name' => 'AI Photo processing'],
            ['key' => 'employees', 'name' => 'Employees'],
            ['key' => 'products', 'name' => 'Products'],
            ['key' => 'quotes', 'name' => 'Offers'],
            ['key' => 'invoices', 'name' => 'Invoices'],
            ['key' => 'agreements', 'name' => 'Employment agreements'],
            ['key' => 'expenses', 'name' => 'Costs'],
            ['key' => 'projects', 'name' => 'Projects'],
            ['key' => 'project_calculator', 'name' => 'Calculator'],
            ['key' => 'reputation', 'name' => 'Reputation management'],
            ['key' => 'request_idea', 'name' => 'Request Idee'],
            ['key' => 'partners', 'name' => 'Partners'],
            ['key' => 'community', 'name' => 'Community'],
            ['key' => 'support', 'name' => 'Support'],
        ];

        foreach ($features as $feature) {
            Feature::firstOrCreate(
                ['key' => $feature['key']],
                ['name' => $feature['name']]
            );
        }
    }
}
