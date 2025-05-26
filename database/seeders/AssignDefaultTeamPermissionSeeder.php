<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\CompanyTeam;
use App\Models\CompanyTeamPermission;
use App\Models\Permission;
use App\Models\Feature;
use App\Models\FeaturePackage;
use App\Models\CompanyPackageItem;
use Illuminate\Database\Seeder;

class AssignDefaultTeamPermissionSeeder extends Seeder
{
    public function run(): void
    {
        $companies = Company::all();

        foreach ($companies as $company) {
            $packageItem = CompanyPackageItem::where('company_id', $company->id)
                ->where('is_active', true)
                ->with('package')
                ->first();

            if (!$packageItem) {
                continue;
            }

            $package = $packageItem->package;
            $features = FeaturePackage::where('package_id', $package->id)
                ->pluck('feature_id')
                ->toArray();

            $permissions = Permission::where(function ($query) use ($features) {
                $query->where(function ($q) use ($features) {
                    foreach ($features as $featureId) {
                        $feature = Feature::find($featureId);
                        if ($feature) {
                            $q->orWhere('name', 'like', $feature->key . '.%');
                        }
                    }
                });
            })->pluck('id')->toArray();

            // Ambil team default (misalnya yang bernama 'Default' atau 'Administrator')
            $defaultTeam = CompanyTeam::where('company_id', $company->id)
                ->where('name', 'Default') // Sesuaikan dengan tim default yang kamu buat
                ->first();

            if (!$defaultTeam) {
                continue;
            }

            // Assign permissions ke team
            foreach ($permissions as $permissionId) {
                CompanyTeamPermission::firstOrCreate([
                    'company_team_id' => $defaultTeam->id,
                    'permission_id' => $permissionId,
                ]);
            }

            $this->command->info("Assigned " . count($permissions) . " permissions to team {$defaultTeam->name} of company {$company->name}");
        }
    }
}
