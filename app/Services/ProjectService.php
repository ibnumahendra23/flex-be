<?php

namespace App\Services;

use App\DTOs\ProjectDTO;
use App\Models\Project;
use App\Repositories\ProjectRepositoryInterface;

class ProjectService
{
    protected $repository;

    public function __construct(ProjectRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function index($request)
    {
        return $this->repository->paginate($request);
    }

    public function show($id)
    {
        return $this->repository->findOrFail($id);
    }

    public function store(ProjectDTO $dto): Project
    {
        return $this->repository->create($dto);
    }

    public function update($id, ProjectDTO $dto): Project
    {
        return $this->repository->update($id, $dto);
    }

    public function destroy($id)
    {
        return $this->repository->delete($id);
    }
}
