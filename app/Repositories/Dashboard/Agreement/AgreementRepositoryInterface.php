<?php

namespace App\Repositories\Dashboard\Agreement;

use App\Models\Agreement;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

interface AgreementRepositoryInterface
{
    public function listAgreements(Request $request): LengthAwarePaginator;
    public function storeAgreement(array $data): Agreement;
    public function showAgreement(Agreement $data): Agreement;
}
