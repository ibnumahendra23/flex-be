<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Feature;
use App\Models\Permission;
use App\Models\Role;
use App\Models\Package;
use App\Models\FeaturePackage;

class FeaturePackageSeeder extends Seeder
{
    public function run(): void
    {
        $packages = Package::all()->keyBy('name'); // Basic, Pro, Enterprise
        $features = Feature::all()->keyBy('key');

        // Define which features belong to which package
        $map = [
            'Basic' => ['general', 'lead', 'company'],
            'Pro' => ['general', 'lead', 'company', 'invoice', 'project', 'team'],
            'Enterprise' => ['general', 'lead', 'company', 'invoice', 'project', 'team', 'community', 'support'],
        ];

        foreach ($map as $packageName => $featureKeys) {
            $package = $packages[$packageName] ?? null;
            if (!$package) continue;

            foreach ($featureKeys as $key) {
                $feature = $features[$key] ?? null;
                if (!$feature) continue;

                FeaturePackage::firstOrCreate([
                    'feature_id' => $feature->id,
                    'package_id' => $package->id,
                    'type' => 'monthly'
                ]);

                FeaturePackage::firstOrCreate([
                    'feature_id' => $feature->id,
                    'package_id' => $package->id,
                    'type' => 'yearly'
                ]);
            }
        }
    }
}
