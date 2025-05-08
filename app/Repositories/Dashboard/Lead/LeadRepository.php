<?php

namespace App\Repositories\Dashboard\Lead;

use App\DTOs\Dashboard\LeadDTO;
use App\Models\Lead;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class LeadRepository implements LeadRepositoryInterface
{
    public function index(Request $request): LengthAwarePaginator
    {
        return Lead::with('address')
            ->filter($request->only(['search', 'date']))
            ->orderBy($request->input('sort_by', 'created_at'), $request->input('sort_dir', 'desc'))
            ->paginate($request->input('per_page', 10));
    }

    public function show(Lead $data): Lead
    {
        return $data->load('address');
    }

    public function store(LeadDTO $dto): Lead
    {
        $lead = Lead::create($dto->toArray());

        if (!empty($dto->address())) {
            $lead->address()->create($dto->address());
        }

        return $lead->fresh('address');
    }

    public function update(LeadDTO $dto, Lead $data): Lead
    {
        $data->update($dto->toArray());

        if (!empty($dto->address())) {
            $data->address()->updateOrCreate([], $dto->address());
        }

        return $data->fresh('address');
    }

    public function destroy(Lead $data): Lead
    {
        $data->load('address');
        $data->delete();
        return $data;
    }
}
