<?php

namespace App\Repositories\Dashboard\Lead;

use App\Models\Lead;
use App\Models\LeadNote;
use Auth;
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

        $query = Lead::with(['address', 'companies' => function ($q) use ($filters) {
            if (isset($filters['status']) && $filters['status'] !== 'all' && $filters['status'] !== '' && $filters['status'] !== null) {
                $q->where('company_leads.status', $filters['status']);
            }
        }])
            ->filter($filters)
            ->search($search);

        if (!empty($companyIds)) {
            $query->whereHas('companies', fn ($q) =>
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
        ->with(['address' => fn ($q) => $q->withTrashed()])
        ->whereIn('id', $ids)
        ->get();
    }

    public function show(Lead $lead): Lead
    {
        return $lead->load('address');
    }

    public function destroy(Lead $lead, bool $force = false): Lead
    {
        $lead->loadMissing(['address' => fn ($q) => $q->withTrashed()]);

        if ($force && $lead->trashed()) {
            $lead->forceDelete();
        } else {
            $lead->delete();
        }

        return $lead;
    }

    public function detailSummary(Lead $lead): array
    {
        return[
            'total_value' => 0,
            'paid' => 0,
            'last_quote' => 'sent',
            'last_invoice' => 'sent',
        ];
    }

    // ==================================== Lead Notes ==================================\\
    public function listLeadNotes(Lead $data, $request): LengthAwarePaginator
    {
        $perPage = $request->input('per_page', 10);

        $query = $data->notes();

        return $query->paginate($perPage);
    }

    public function storeLeadNote(Lead $data, array $input): LeadNote
    {
        $input['created_by'] = Auth::user()->id;

        return $data->notes()->create($input);
    }

    public function destroyLeadNotes(LeadNote $leadNote, bool $force = false): LeadNote
    {
        if ($force) {
            $leadNote->forceDelete();
        } else {
            $leadNote->delete();
        }

        return $leadNote;
    }
    public function getLeadNoteByIds(array $ids): Collection
    {
        return LeadNote::withTrashed()
        ->whereIn('id', $ids)
        ->get();
    }
}
