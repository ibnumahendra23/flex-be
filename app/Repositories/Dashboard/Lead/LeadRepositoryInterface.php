<?php

namespace App\Repositories\Dashboard\Lead;

use App\Models\Lead;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Collection;
use App\Models\User;

interface LeadRepositoryInterface
{
    public function index(Request $request, User $data): LengthAwarePaginator;
    public function getByIds(array $ids): Collection;
    public function show(Lead $data): Lead;
    public function store(User $data, array $input): Lead;
    public function update(Lead $data, array $input): Lead;
    public function destroy(Lead $data, bool $force = false): Lead;
}
