<?php

namespace App\Repositories;

use App\DTOs\ProjectDTO;
use App\Models\Project;

interface ProjectRepositoryInterface
{
    public function paginate($request);
    public function find($id);
    public function findOrFail($id);
    public function create(ProjectDTO $dto): Project;
    public function update($id, ProjectDTO $dto): Project;
    public function delete($id);
}
