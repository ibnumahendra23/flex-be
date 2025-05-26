<?php


namespace App\Repositories\Dashboard\LeadAddress;

use App\Models\Lead;
use App\Models\LeadAddress;

interface LeadAddressRepositoryInterface
{
    public function create(Lead $lead, array $data): LeadAddress;
    public function updateOrCreate(Lead $lead, array $data): LeadAddress;
}