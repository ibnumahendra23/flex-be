<?php

namespace App\Repositories\Dashboard\Lead;

use App\Models\Lead;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

class LeadRepository implements LeadRepositoryInterface
{
    public function index(Request $request, array $companyIds = []): LengthAwarePaginator
    {
        $search  = $request->input('search');
        $perPage = $request->input('per_page', 10);
        $filters = (array) $request->input('filters', []);
        $sorts   = (array) $request->input('sorts', []);

        $query = Lead::with('lead_addresses')
            ->filter($filters)
            ->search($search);

        if (!empty($companyIds)) {
            $query->whereHas('companies', fn ($q) =>
                $q->whereIn('companies.id', $companyIds)
            );
        }

        !empty($sorts)
            ? $query->sorts($sorts)
            : $query->orderBy('created_at', 'desc');

        return $query->paginate($perPage);
    }

    public function store(array $input): Lead
    {
        return Lead::create($input);
    }

    public function update(Lead $lead, array $input): Lead
    {
        $lead->update($input);
        return $lead;
    }

    public function getByIds(array $ids): Collection
    {
        return Lead::withTrashed()
        ->with(['lead_addresses' => fn ($q) => $q->withTrashed()])
        ->whereIn('id', $ids)
        ->get();
    }

    public function show(Lead $lead): Lead
    {
        return $lead->load('lead_addresses');
    }

    public function destroy(Lead $lead, bool $force = false): Lead
    {
        $lead->loadMissing(['lead_addresses' => fn ($q) => $q->withTrashed()]);

        if ($force && $lead->trashed()) {
            $lead->forceDelete();
        } else {
            $lead->delete();
        }

        return $lead;
    }
}