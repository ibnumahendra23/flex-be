<?php

namespace App\Repositories\Dashboard\Calculator;


use App\Models\Calculator;
use App\Models\CalculatorMaterial;
use App\Models\CalculatorReceipt;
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

            $calculator = Calculator::create($request->all());

            if ($request->has('materials')) {
                $calculator->materials()->createMany($request->input('materials'));
            }

            if ($request->has('material_rates')) {
                $calculator->materialRates()->createMany($request->input('material_rates'));
            }

            if ($request->has('others')) {
                $calculator->others()->createMany($request->input('others'));
            }
            return $calculator;
        });
    }

    public function showCalculator(Calculator $calculator): Calculator
    {
        return $calculator;
    }

    public function updateCalculator($calculator, $request): Calculator
    {
        return DB::transaction(function () use ($calculator, $request) {
            $calculator->update($request->all());

            $materials = $request->input('materials', []);
            $materialsIds = array_column($materials, 'id');
            $calculator->materials()->whereNotIn('id', $materialsIds)->delete();
            foreach ($materials as $material) {
                if (isset($material['id'])) {
                    $calculator->materials()->where('id', $material['id'])->update($material);
                } else {
                    $calculator->materials()->create($material);
                }
            }

            $materialRates = $request->input('material_rates', []);
            $materialRatesIds = array_column($materialRates, 'id');
            $calculator->materialRates()->whereNotIn('id', $materialRatesIds)->delete();
            foreach ($materialRates as $materialRate) {
                if (isset($materialRate['id'])) {
                    $calculator->materialRates()->where('id', $materialRate['id'])->update($materialRate);
                } else {
                    $calculator->materialRates()->create($materialRate);
                }
            }

            $others = $request->input('others', []);
            $othersIds = array_column($others, 'id');
            $calculator->others()->whereNotIn('id', $othersIds)->delete();
            foreach ($others as $other) {
                if (isset($other['id'])) {
                    $calculator->others()->where('id', $other['id'])->update($other);
                } else {
                    $calculator->others()->create($other);
                }
            }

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
}
