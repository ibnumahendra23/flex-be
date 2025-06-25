<?php

namespace App\Services\Dashboard;

use App\Models\Agreement;
use App\Models\Project;
use App\Repositories\Dashboard\Agreement\AgreementRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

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

    // public function update($id, array $data): Agreement
    // {
    //     return $this->repository->update($id, $data);
    // }

    // public function destroy($id): Agreement
    // {
    //     return $this->repository->destroy($id);
    // }
}
