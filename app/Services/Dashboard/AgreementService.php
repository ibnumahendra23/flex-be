<?php

namespace App\Services\Dashboard;

use App\Models\Project;
use App\Repositories\Dashboard\Agreement\AgreementRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class AgreementService
{
    protected $repository;

    public function __construct(AgreementRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function index($request): LengthAwarePaginator
    {
        return $this->repository->index($request);
    }

    // public function show($id): Project
    // {
    //     return $this->repository->show($id);
    // }

    // public function store(array $data): Project
    // {
    //     return $this->repository->store($data);
    // }

    // public function update($id, array $data): Project
    // {
    //     return $this->repository->update($id, $data);
    // }

    // public function destroy($id): Project
    // {
    //     return $this->repository->destroy($id);
    // }
}
