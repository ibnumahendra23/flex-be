<?php

namespace App\Services\Dashboard;

use App\Models\Company;
use App\Models\FeaturePackage;
use App\Repositories\Dashboard\Admin\AdminRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

class AdminService
{

    public function __construct(
        protected AdminRepositoryInterface $repository
    ) {}

    // ================================== Member ==================================\\
    public function listMembers($request): LengthAwarePaginator
    {
        return $this->repository->listMembers($request);
    }
    public function statusMember(Company $company_id, array $request): Company
    {
        return $this->repository->statusMember($company_id, $request);
    }

    public function memberAddPeriode(Company $company_id, array $request): Collection
    {
        return $this->repository->memberAddPeriode($company_id, $request);
    }
    

    // ================================== Subscription ==================================\\
    public function listSubscriptions($request): LengthAwarePaginator
    {
        return $this->repository->listSubscriptions($request);
    }

    // ================================== Package ==================================\\
    public function listPackage($request): LengthAwarePaginator
    {
        return $this->repository->listPackage($request);
    }
    public function listPackageFeatures($request): LengthAwarePaginator
    {
        return $this->repository->listPackageFeatures($request);
    }

    public function listPackageFeaturesCategory(): array
    {
        return $this->repository->listPackageFeaturesCategory();
    }

    public function updateFeatureStatus($request): FeaturePackage
    {
        return $this->repository->updateFeatureStatus($request);
    }

}
