<?php

namespace App\Repositories\Dashboard\Lead;

use App\DTOs\Dashboard\LeadDTO;
use App\Models\Lead;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;

class LeadRepository implements LeadRepositoryInterface
{
    // public function index(Request $request): LengthAwarePaginator
    // {
    //     return Lead::with('address')
    //         ->filter($request->only(['search', 'date']))
    //         ->orderBy($request->input('sort_by', 'created_at'), $request->input('sort_dir', 'desc'))
    //         ->paginate($request->input('per_page', 10));
    // }

    public function index(Request $request): LengthAwarePaginator
    {
        // Pull the pieces out of the request
        $search    = $request->input('search', null);
        $perPage   = $request->input('per_page', 10);
        $filters  = (array) $request->input('filters', []);
        $sorts    = (array) $request->input('sorts', []);

        Log::debug('Sorts:', $request->input('sorts', []));


        // Build query
        $query = Lead::with('address')
            ->filter((array)$filters)
            ->search($search);

        if (! empty($sorts)) {
            $query->sorts($sorts);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        // Paginate
        return $query->paginate($perPage);
    }

    public function show(Lead $data): Lead
    {
        return $data->load('address');
    }

    public function getByIds(array $ids): Collection
    {
        return Lead::with('address')->whereIn('id', $ids)->get();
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

    public function destroy(Lead $data, bool $force = false): Lead
    {
        $data->load('address');
        $data->load('address');

        if ($force) {
            $data->forceDelete();
        } else {
            $data->delete();
        }

        return $data;
    }
}
