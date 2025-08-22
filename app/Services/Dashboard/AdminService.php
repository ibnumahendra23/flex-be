<?php

namespace App\Services\Dashboard;

use App\Repositories\Dashboard\Admin\AdminRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class AdminService
{

    public function __construct(
        protected AdminRepositoryInterface $repository
    ) {}

    public function listMembers($request): LengthAwarePaginator
    {
        return $this->repository->listMembers($request);
    }

    public function listSubscriptions($request): LengthAwarePaginator
    {
        return $this->repository->listSubscriptions($request);
    }

    public function listPackage($request): LengthAwarePaginator
    {
        return $this->repository->listPackage($request);
    }

}
