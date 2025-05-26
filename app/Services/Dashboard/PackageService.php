<?php

namespace App\Services\Dashboard;

use App\Models\Package;
use App\Repositories\Dashboard\Package\PackageRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class PackageService
{
    protected $repository;

    public function __construct(PackageRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function index($request): LengthAwarePaginator
    {
        return $this->repository->index($request);
    }

    public function show($id): Package
    {
        return $this->repository->show($id);
    }
}
