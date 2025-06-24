<?php

namespace App\Repositories\Dashboard\Agreement;

use App\Models\CompanyProductCategory;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class AgreementRepository implements AgreementRepositoryInterface
{
    public function listAgreement(Request $request): LengthAwarePaginator
    {
        $perPage = $request->input('per_page', 10);

        $user = auth()->user();
        $mainCompany = $user->mainCompany();
        $query = CompanyProductCategory::where('company_id', $mainCompany->id);
        $query->withCount('products');

        return $query->paginate($perPage);
    }

}
