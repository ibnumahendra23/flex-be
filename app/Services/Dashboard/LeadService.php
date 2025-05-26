<?php

namespace App\Services\Dashboard;

use App\Models\Lead;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use App\Repositories\Dashboard\Lead\LeadRepositoryInterface;
use App\Repositories\Dashboard\LeadAddress\LeadAddressRepositoryInterface;
use App\Enums\LeadStatusEnum;
use Illuminate\Support\Str;

class LeadService
{
    public function __construct(
        protected LeadRepositoryInterface $leadRepository,
        protected LeadAddressRepositoryInterface $addressRepository
    ) {}

    public function index(Request $request): LengthAwarePaginator
    {
        $user = Auth::user();
        $companyIds = $user->companies()->pluck('companies.id')->toArray();
        return $this->leadRepository->index($request, $companyIds);
    }

    public function show(Lead $lead): Lead
    {
        return $this->leadRepository->show($lead);
    }

    public function store(array $input): Lead
    {
        $user = Auth::user();
        $address = $input['lead_addresses'] ?? [];
        unset($input['lead_addresses']);

        $lead = $this->leadRepository->store($input);

        if (!empty($address)) {
            $this->addressRepository->create($lead, $address);
        }

        if ($user->companies()->exists()) {
            $companyIds = $user->companies()->pluck('companies.id')->toArray();
            // $lead->companies()->sync($companyIds);
            foreach ($companyIds as $companyId) {
                $lead->companies()->attach($companyId, [
                    'id' => Str::uuid(), 
                    'status' => LeadStatusEnum::NEW->value,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        return $lead->fresh('lead_addresses');
    }

    public function update(Lead $lead, array $input): Lead
    {
        $address = $input['lead_addresses'] ?? [];
        unset($input['lead_addresses']);

        $this->leadRepository->update($lead, $input);

        if (!empty($address)) {
            $this->addressRepository->updateOrCreate($lead, $address);
        }

        return $lead->fresh('lead_addresses');
    }

    public function destroy(array $ids, bool $force = false): Collection
    {
        $leads = $this->leadRepository->getByIds($ids);
        foreach ($leads as $lead) {
            $this->leadRepository->destroy($lead, $force);
        }
        
        return $leads;
    }
}