<?php

namespace App\Repositories\Dashboard\Agreement;

use App\Models\Agreement;
use App\Models\Lead;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

interface AgreementRepositoryInterface
{
    public function listAgreements(Request $request): LengthAwarePaginator;
    public function storeAgreement(array $data): Agreement;
    public function showAgreement(Agreement $data): Agreement;
    public function getByIds(array $ids): Collection;
    public function destroyAgreement(Agreement $agreement, bool $force = false): Agreement;
    public function updateAgreement(Agreement $Agreement, array $input): Agreement;
    public function send(Agreement $data, array $input): Agreement;
    public function portalAgreement(string $lead, string $agreement): Agreement;
    public function portalAgreementStatus(string $lead, string $agreement, array $input): Agreement;
    public function portalAgreementRevision(string $lead, string $agreement, array $input): Agreement;
    public function listPortalAgreement(Lead $lead, Request $request) : LengthAwarePaginator;
}
