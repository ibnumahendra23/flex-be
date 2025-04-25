<?php

namespace App\Repositories\Dashboard\Project;

use App\DTOs\Dashboard\ProjectDTO;
use App\Models\Dashboard\Project;
use Illuminate\Pagination\LengthAwarePaginator;

interface ProjectRepositoryInterface
{
    public function paginate($request): LengthAwarePaginator;
    public function find($id): ?Project;
    public function findOrFail($id): Project;
    public function create(ProjectDTO $dto): Project;
    public function update($id, ProjectDTO $dto): Project;
    public function delete($id): Project;
}
