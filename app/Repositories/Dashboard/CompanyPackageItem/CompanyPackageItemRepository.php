<?php

namespace App\Repositories\Dashboard\CompanyPackageItem;

use Illuminate\Support\Facades\DB;
use App\Models\Company;
use App\Models\PackageItem;
use App\Models\CompanyPackageItem;

class CompanyPackageItemRepository implements CompanyPackageItemRepositoryInterface
{
    public function update(Company $company, string $package_item_id): CompanyPackageItem
    {
        return DB::transaction(function () use ($company, $package_item_id) {
            $packageItem = PackageItem::findOrFail($package_item_id);

            $companyPackageItem = CompanyPackageItem::where('company_id', $company->id)->first();

            if ($companyPackageItem) {
                $companyPackageItem->update([
                    'package_item_id' => $packageItem->id,
                    'is_active' => true,
                ]);

                return $companyPackageItem;
            }

            return CompanyPackageItem::create([
                'company_id' => $company->id,
                'package_item_id' => $packageItem->id,
                'is_active' => true,
            ]);
        });
    }


    public function findActiveCompanyPackageItem(Company $company): ?CompanyPackageItem
    {
        return CompanyPackageItem::with('package_item')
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
