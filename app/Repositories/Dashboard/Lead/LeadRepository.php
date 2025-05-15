<?php

namespace App\Repositories\Dashboard\Lead;

use App\DTOs\Dashboard\LeadDTO;
use App\Models\Lead;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use App\Models\User;

class LeadRepository implements LeadRepositoryInterface
{
    public function index(Request $request, User $user): LengthAwarePaginator
    {
        $search    = $request->input('search', null);
        $perPage   = $request->input('per_page', 10);
        $filters  = (array) $request->input('filters', []);
        $sorts    = (array) $request->input('sorts', []);

        $query = Lead::with('address')
            ->filter((array)$filters)
            ->search($search);

        if ($user->isCompany()) {
            $companyIds = $user->companies()->pluck('companies.id');

            $query->whereHas(
                'companies',
                fn($q) =>
                $q->whereIn('companies.id', $companyIds)
            );
        }

        if (!empty($sorts)) {
            $query->sorts($sorts);
        } else {
            $query->orderBy('created_at', 'desc');
        }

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

    public function store(LeadDTO $dto, User $user): Lead
    {
        $lead = Lead::create($dto->toArray());

        if (!empty($dto->address())) {
            $lead->address()->create($dto->address());
        }

        if ($user->isCompany()) {
            $company = $user->mainCompany?->company;

            if ($company) {
                $company->leads()->attach($lead->id);
            }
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

        if ($force) {
            $data->forceDelete();
        } else {
            $data->delete();
        }

        return $data;
    }
}
