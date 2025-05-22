<?php

namespace App\Repositories\Dashboard\Lead;

use App\Models\Lead;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use App\Models\User;

class LeadRepository implements LeadRepositoryInterface
{
    public function index(Request $request, User $data): LengthAwarePaginator
    {
        $search    = $request->input('search', null);
        $perPage   = $request->input('per_page', 10);
        $filters  = (array) $request->input('filters', []);
        $sorts    = (array) $request->input('sorts', []);

        $query = Lead::with('address')
            ->filter((array)$filters)
            ->search($search);

        if ($data->isCompany()) {
            $companyIds = $data->companies()->pluck('companies.id');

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

    public function store(User $data, array $input): Lead
    {
        $address = $data['address'] ?? [];
        unset($data['address']);

        $lead = Lead::create($data);

        if (!empty($address)) {
            $lead->address()->create($address);
        }

        if ($data->isCompany()) {
            $company = $data->company?->company;

            if ($company) {
                $company->leads()->syncWithoutDetaching([$lead->id]);
            }
        }

        return $lead->fresh('address');
    }

    public function update(Lead $data, array $input): Lead
    {
        $address = $input['address'] ?? [];
        unset($input['address']);

        $data->update($input);

        if (!empty($address)) {
            $data->address()->updateOrCreate([], $address);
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
