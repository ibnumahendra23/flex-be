<?php

namespace App\Repositories\Dashboard\Agreement;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

interface AgreementRepositoryInterface
{
    public function listAgreement(Request $request): LengthAwarePaginator;
}
