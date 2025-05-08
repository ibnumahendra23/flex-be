<?php

namespace App\Repositories\Dashboard\Lead;

use App\DTOs\Dashboard\LeadDTO;
use App\Models\Lead;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

interface LeadRepositoryInterface
{
    public function index(Request $request): LengthAwarePaginator;
    public function show(Lead $data): Lead;
    public function store(LeadDTO $dto): Lead;
    public function update(LeadDTO $dto, Lead $data): Lead;
    public function destroy(Lead $lead): Lead;
}
