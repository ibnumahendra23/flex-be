<?php

namespace App\Repositories\Dashboard\LeadAddress;

use App\Models\Lead;
use App\Models\LeadAddress;

class LeadAddressRepository implements LeadAddressRepositoryInterface
{
    public function create(Lead $lead, array $data): LeadAddress
    {
        return $lead->lead_addresses()->create($data);
    }

    public function updateOrCreate(Lead $lead, array $data): LeadAddress
    {
        return $lead->lead_addresses()->updateOrCreate([], $data);
    }
}