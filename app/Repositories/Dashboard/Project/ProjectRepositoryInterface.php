<?php

namespace App\Repositories\Dashboard\Project;

use App\Models\Project;
use App\Models\ProjectNote;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface ProjectRepositoryInterface
{
    public function index($request): LengthAwarePaginator;
    public function listSummary(): array;
    public function show($id): Project;
    public function store(array $data): Project;
    public function update($id, array $data): Project;
    public function destroy(Project $project, bool $force = false): Project;
    public function getByIds(array $ids): Collection;

    public function listProjectNote(Project $project, $request): LengthAwarePaginator;
    public function storeProjectNote(Project $project, array $input): Collection;
}
