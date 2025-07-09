<?php

namespace App\Repositories\Dashboard\Project;

use App\Models\Project;
use Illuminate\Pagination\LengthAwarePaginator;

interface ProjectRepositoryInterface
{
    public function index($request): LengthAwarePaginator;
    public function listSummary(): array;
    public function show($id): Project;
    public function store(array $data): Project;
    public function update($id, array $data): Project;
    public function destroy($id): Project;
}
