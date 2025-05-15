<?php

namespace App\Services\Dashboard;

use App\Models\Company;
use App\Repositories\Dashboard\Company\CompanyRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CompanyService
{
    protected $repository;

    public function __construct(CompanyRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function index($request): LengthAwarePaginator
    {
        return $this->repository->index($request);
    }

    public function show($id): Company
    {
        return $this->repository->show($id);
    }

    public function store(array $data): Company
    {
        return $this->repository->store($data);
    }

    public function update($id, array $data): Company
    {
        return $this->repository->update($id, $data);
    }

    public function destroy($id): Company
    {
        return $this->repository->destroy($id);
    }
}
