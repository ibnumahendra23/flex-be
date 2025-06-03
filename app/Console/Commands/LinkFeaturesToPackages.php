<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Package;
use App\Models\Feature;
use App\Models\FeaturePackage;
use Illuminate\Support\Facades\DB;

class LinkFeaturesToPackages extends Command
{
    protected $signature = 'packages:link-features';
    protected $description = 'Link existing features to packages';

    public function handle()
    {
        $this->info('Linking existing features to packages...');
        
        DB::beginTransaction();
        
        try {
            // Get all packages
            $packages = Package::all();
            if ($packages->isEmpty()) {
                $this->error('No packages found!');
                return 1;
            }
            
            // Get all features
            $features = Feature::all()->keyBy('key');
            if ($features->isEmpty()) {
                $this->error('No features found!');
                return 1;
            }
            
            // Define which features belong to which package by name
            $map = [
                'Basic' => ['general', 'lead', 'company'],
                'Pro' => ['general', 'lead', 'company', 'invoice', 'project', 'team'],
                'Enterprise' => ['general', 'lead', 'company', 'invoice', 'project', 'team', 'community', 'support'],
            ];
            
            $totalCreated = 0;
            
            // Loop through each package and associate features
            foreach ($packages as $package) {
                $packageName = $package->name;
                
                if (!isset($map[$packageName])) {
                    $this->warn("Package '{$packageName}' not found in the map. Skipping.");
                    continue;
                }
                
                foreach ($map[$packageName] as $featureKey) {
                    $feature = $features[$featureKey] ?? null;
                    
                    if (!$feature) {
                        $this->warn("Feature '{$featureKey}' not found. Skipping.");
                        continue;
                    }
                    
                    // Create association
                    $featurePackage = FeaturePackage::firstOrCreate([
                        'feature_id' => $feature->id,
                        'package_id' => $package->id,
                    ])->wasRecentlyCreated;
                    
                    if ($featurePackage) $totalCreated++;
                }
            }
            
            DB::commit();
            
            if ($totalCreated > 0) {
                $this->info("Successfully created {$totalCreated} feature-package links");
            } else {
                $this->info("All feature-package links already exist. No changes made.");
            }
            
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error('An error occurred: ' . $e->getMessage());
            return 1;
        }
        
        return 0;
    }
}
