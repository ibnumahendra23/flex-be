<?php


namespace App\Services;

use App\Models\Company;
use App\Models\Permission;

class PermissionAssignmentService
{
    public function getPermissionsForCompany(Company $company): array
    {
        $packageItem = $company->activePackageItem;

        if (!$packageItem) {
            return [];
        }

        $features = $packageItem->package->features; // make sure you eager load

        return Permission::where(function ($q) use ($features) {
            foreach ($features as $feature) {
                $q->orWhere('name', 'like', $feature->key . '.%');
            }
        })->pluck('id')->toArray();
    }
}
