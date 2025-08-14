<?php

namespace App\Services\Dashboard;

use App\Models\Agreement;
use App\Models\Lead;
use App\Models\Project;
use App\Repositories\Dashboard\Agreement\AgreementRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Request;

class AgreementService
{

    public function __construct(
        protected AgreementRepositoryInterface $agremeentRepository
    ) {}

    public function listAgreements($request): LengthAwarePaginator
    {
        return $this->agremeentRepository->listAgreements($request);
    }

    public function showAgreement($id): Agreement
    {
        return $this->agremeentRepository->showAgreement($id);
    }

    public function storeAgreement(array $data): Agreement
    {
        return $this->agremeentRepository->storeAgreement($data);
    }

    public function updateAgreement(Agreement $Agreement, array $input): Agreement
    {

        return $this->agremeentRepository->updateAgreement($Agreement, $input);
    }

    public function destroyAgreement(array $ids, bool $force = false): Collection
    {
        $leads = $this->agremeentRepository->getByIds($ids);
        foreach ($leads as $lead) {
            $this->agremeentRepository->destroyAgreement($lead, $force);
        }
        
        return $leads;
    }

    public function send(Agreement $data, array $input): Agreement
    {
        return $this->agremeentRepository->send($data, $input);
    }

    public function portalAgreement(string $lead, string $agreement): Agreement
    {
        return $this->agremeentRepository->portalAgreement($lead, $agreement);
    }

    public function portalAgreementStatus(string $lead, string $agreement, array $input): Agreement
    {
        return $this->agremeentRepository->portalAgreementStatus($lead, $agreement, $input);
    }

    public function portalAgreementRevision(string $lead, string $agreement, array $input): Agreement
    {
        return $this->agremeentRepository->portalAgreementRevision($lead, $agreement, $input);
    }
    public function listPortalAgreement(Lead $lead, $request): LengthAwarePaginator
    {
        return $this->agremeentRepository->listPortalAgreement($lead, $request);
    }
}
