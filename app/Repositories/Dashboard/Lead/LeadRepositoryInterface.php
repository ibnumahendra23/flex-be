<?php

namespace App\Repositories\Dashboard\Lead;

use App\DTOs\Dashboard\LeadDTO;
use App\Models\Lead;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Collection;
use App\Models\User;

interface LeadRepositoryInterface
{
    public function index(Request $request, User $user): LengthAwarePaginator;
    public function getByIds(array $ids): Collection;
    public function show(Lead $data): Lead;
    public function store(LeadDTO $dto, User $user): Lead;
    public function update(LeadDTO $dto, Lead $data): Lead;
    public function destroy(Lead $lead, bool $force = false): Lead;
}
