<?php

namespace App\Repositories\Dashboard\CompanyPackageItem;

use Illuminate\Support\Facades\DB;
use App\Models\Company;
use App\Models\CompanyPackageItem;

class CompanyPackageItemRepository implements CompanyPackageItemRepositoryInterface
{
    public function update(Company $company, string $package_item_id): CompanyPackageItem
    {
        return DB::transaction(function () use ($company, $package_item_id) {
            CompanyPackageItem::where('company_id', $company->id)
                ->where('is_active', true)
                ->update(['is_active' => false]);

            return CompanyPackageItem::create([
                'company_id' => $company->id,
                'package_item_id' => $package_item_id,
                'is_active' => true,
            ]);
        });
    }


    public function findActiveCompanyPackageItem(Company $company): ?CompanyPackageItem
    {
        return CompanyPackageItem::with('packageItem')
            ->where('company_id', $company->id)
            ->where('is_active', true)
            ->first();
    }

    public function assignPackageItemToCompany(Company $company, string $package_item_id): CompanyPackageItem
    {
        return CompanyPackageItem::create([
            'company_id' => $company->id,
            'package_item_id' => $package_item_id,
            'is_active' => true,
        ]);
    }
}
