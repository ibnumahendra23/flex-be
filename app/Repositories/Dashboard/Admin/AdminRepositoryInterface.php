<?php

namespace App\Repositories\Dashboard\Admin;

use App\Models\Company;
use App\Models\FeaturePackage;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

interface AdminRepositoryInterface
{
    public function listMembers(Request $request): LengthAwarePaginator;
    public function statusMember(Company $company, array $request): Company;
    public function memberAddPeriode(Company $company, array $request): Collection;
    
    public function listSubscriptions(Request $request): LengthAwarePaginator;

    public function listPackage(Request $request): LengthAwarePaginator;
    public function listPackageFeatures(Request $request): LengthAwarePaginator;
    public function listPackageFeaturesCategory(): array;
    public function updateFeatureStatus(Request $request): FeaturePackage;
}
