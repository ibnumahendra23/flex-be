<?php

namespace App\Repositories\Dashboard\CompanyPackageItem;

use App\Models\Company;
use App\Models\CompanyPackageItem;

interface CompanyPackageItemRepositoryInterface
{
    public function update(Company $company, string $package_item_id): CompanyPackageItem;
    public function findActiveCompanyPackageItem(Company $company): ?CompanyPackageItem;
    public function assignPackageItemToCompany(Company $company, string $package_item_id): CompanyPackageItem;
}
