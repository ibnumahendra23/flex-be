<?php

namespace App\Repositories\Dashboard\Cost;

use App\Models\Cost;
use App\Models\Project;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

interface CostRepositoryInterface
{
    public function index(Request $request): LengthAwarePaginator;
    public function store(array $data): Cost;
    public function show(Cost $data): Cost;
    public function getByIds(array $ids): Collection;
    public function destroy(Cost $cost, bool $force = false): Cost;
    public function update(Cost $cost, array $input): Cost;
    public function attachments(Cost $cost, array $input): Cost;

    public function listAttachments(Cost $data, Request $request): LengthAwarePaginator;
}
