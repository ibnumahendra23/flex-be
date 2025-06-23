<?php

namespace App\Repositories\Dashboard\Product;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

interface AgreementRepositoryInterface
{
    public function listAgreement(Request $request): LengthAwarePaginator;
}
