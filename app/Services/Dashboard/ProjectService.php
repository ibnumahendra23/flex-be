<?php

namespace App\Services\Dashboard;

use App\Models\Project;
use App\Models\ProjectNote;
use App\Repositories\Dashboard\Project\ProjectRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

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

    public function listSummary(): array
    {
        return $this->repository->listSummary();
    }

    public function show($id): Project
    {
        return $this->repository->show($id);
    }

    public function store(array $input): Project
    {
        return $this->repository->store($input);
    }

    public function update($id, array $data): Project
    {
        return $this->repository->update($id, $data);
    }

    public function destroy(array $ids, bool $force = false): Collection
    {
        $leads = $this->repository->getByIds($ids);
        foreach ($leads as $lead) {
            $this->repository->destroy($lead, $force);
        }
        
        return $leads;
    }

    public function listProjectNote(Project $project, $request): LengthAwarePaginator
    {
        return $this->repository->listProjectNote($project, $request);
    }

    public function storeProjectNote(Project $project, array $input): Collection
    {
        return $this->repository->storeProjectNote($project, $input);
    }
}
