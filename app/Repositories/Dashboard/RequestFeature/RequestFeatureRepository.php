<?php

namespace App\Repositories\Dashboard\RequestFeature;

use App\Models\Calculator;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class RequestFeatureRepository implements RequestFeatureRepositoryInterface
{
    public function listAgreements(Request $request): LengthAwarePaginator
    {
        $search  = $request->input('search');
        $lead  = $request->input('lead');
        $perPage = $request->input('per_page', 10);
        $filters = (array) $request->input('filters', []);
        $sorts   = (array) $request->input('sorts', []);

        $user = Auth::user();
        $mainCompany = $user->mainCompany();
        $query = Calculator::where('company_id', $mainCompany->id)->with('lead')
        ->filter($filters)
        ->search($search, $lead);

        if (!empty($sorts)) {
            $query->sorts($sorts);
        } else {
            $query->orderBy('created_at', 'desc');
        }
        return $query->paginate($perPage);
    }


}
