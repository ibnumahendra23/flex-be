<?php

namespace App\Repositories\Dashboard\Calculator;


use App\Models\Calculator;
use App\Models\CalculatorMaterial;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CalculatorRepository implements CalculatorRepositoryInterface
{
    // =================================== Calculator ===================================\\
    public function listCalculators(Request $request): LengthAwarePaginator
    {
        $search  = $request->input('search');
        // $lead  = $request->input('lead');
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

    public function storeCalculator($request): Calculator
    {
        return DB::transaction(function () use ($request) {
            $user = Auth::user();
            $mainCompany = $user->mainCompany();
            $request['company_id'] = $mainCompany->id;

            $calculator = Calculator::create($request);

            return $calculator;
        });
    }

    public function updateCalculator($calculator, $request): Calculator
    {
        return DB::transaction(function () use ($calculator, $request) {
            $calculator->update($request);

            return $calculator;
        });
    }

    public function getCalculatorByIds(array $ids): Collection
    {
        return Calculator::withTrashed()
            ->whereIn('id', $ids)
            ->get();
    }

    public function destroyCalculator(Calculator $calculator, bool $force = false): Calculator
    {
        if ($force && $calculator->trashed()) {
            $calculator->forceDelete();
        } else {
            $calculator->delete();
        }

        return $calculator;
    }

    // =================================== Material ===================================\\
    public function listMaterials(Calculator $calculator_id, Request $request): LengthAwarePaginator
    {
        $search  = $request->input('search');
        // $lead  = $request->input('lead');
        $perPage = $request->input('per_page', 10);
        $filters = (array) $request->input('filters', []);
        $sorts   = (array) $request->input('sorts', []);


        $query = CalculatorMaterial::where('calculator_id', $calculator_id->id)
            ->filter($filters)
            ->search($search);

        if (!empty($sorts)) {
            $query->sorts($sorts);
        } else {
            $query->orderBy('created_at', 'desc');
        }
        return $query->paginate($perPage);
    }

    public function storeMaterial($calculator, $request): CalculatorMaterial
    {
        return DB::transaction(function () use ($calculator, $request) {

            $calculator = $calculator->materials()->create($request);

            return $calculator;
        });
    }

    public function updateMaterial($material, $request): CalculatorMaterial
    {
        return DB::transaction(function () use ($material, $request) {
            $material->update($request);

            return $material;
        });
    }

    public function getCalculatorMaterialByIds(array $ids): Collection
    {
        return CalculatorMaterial::withTrashed()
            ->whereIn('id', $ids)
            ->get();
    }

    public function destroyMaterial($material,  bool $force = false): CalculatorMaterial
    {
        if ($force && $material->trashed()) {
            $material->forceDelete();
        } else {
            $material->delete();
        }

        return $material;
    }
}
