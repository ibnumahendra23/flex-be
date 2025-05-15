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
            ['key' => 'general', 'name' => 'General'],
            ['key' => 'lead', 'name' => 'Lead'],
            ['key' => 'invoice', 'name' => 'Invoice'],
            ['key' => 'company', 'name' => 'Company'],
            ['key' => 'project', 'name' => 'Project'],
            ['key' => 'team', 'name' => 'Team'],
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
