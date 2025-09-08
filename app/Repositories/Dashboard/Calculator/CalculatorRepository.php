<?php

namespace App\Repositories\Dashboard\Calculator;


use App\Models\Calculator;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;

class CalculatorRepository implements CalculatorRepositoryInterface
{
    public function listCalculators(Request $request): LengthAwarePaginator
    {
        $search  = $request->input('search');
        $lead  = $request->input('lead');
        $perPage = $request->input('per_page', 10);
        $filters = (array) $request->input('filters', []);
        $sorts   = (array) $request->input('sorts', []);

        $user = Auth::user();
        $mainCompany = $user->mainCompany();
        $query = Calculator::where('company_id', $mainCompany->id)
            ->filter($filters)
            ->search($search);

        if (!empty($sorts)) {
            $query->sorts($sorts);
        } else {
            $query->orderBy('created_at', 'desc');
        }
        return $query->paginate($perPage);
    }

    public function showCalculator(Calculator $calculator): Calculator
    {
        return $calculator->load([
            'materials',
            'materialRates',
            'others',
        ]);
    }
}
