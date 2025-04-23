<?php

namespace App\Services;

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

    public function store(array $data)
    {
        return $this->repository->create($data);
    }

    public function update($id, array $data)
    {
        return $this->repository->update($id, $data);
    }

    public function destroy($id)
    {
        return $this->repository->delete($id);
    }
}
