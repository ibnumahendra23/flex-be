<?php

namespace App\Services\Dashboard;

use App\DTOs\Dashboard\ProjectDTO;
use App\Models\Dashboard\Project;
use App\Repositories\Dashboard\Project\ProjectRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ProjectService
{
    protected $repository;

    public function __construct(ProjectRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function index($request): LengthAwarePaginator
    {
        return $this->repository->index($request);
    }

    public function show($id): Project
    {
        return $this->repository->show($id);
    }

    public function store(ProjectDTO $dto): Project
    {
        return $this->repository->store($dto);
    }

    public function update($id, ProjectDTO $dto): Project
    {
        return $this->repository->update($id, $dto);
    }

    public function destroy($id): Project
    {
        return $this->repository->destroy($id);
    }
}
