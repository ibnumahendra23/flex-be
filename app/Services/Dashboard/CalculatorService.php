<?php

namespace App\Services\Dashboard;

use App\Exceptions\TranslatableException;
use App\Models\Calculator;
use App\Models\CalculatorMaterial;
use App\Models\CalculatorReceipt;
use App\Repositories\Dashboard\Calculator\CalculatorRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

class CalculatorService
{

    public function __construct(
        protected CalculatorRepositoryInterface $repository
    ) {}

    // =================================== Calculator ===================================\\
    public function listCalculators(Request $request): LengthAwarePaginator
    {
        return $this->repository->listCalculators($request);
    }

    public function showCalculator($calculator): Calculator
    {
        return $this->repository->showCalculator($calculator);
    }

    public function tabsCalculator($calculator, $request): LengthAwarePaginator
    {
        $tabs = $request->query('tab', 'materials');
        $calculator = $this->repository->getCalculatorByIds([$calculator->id]);
        if (!$calculator) {
            throw new TranslatableException(
                404,
                'api.ERROR.CALCULATOR.NOT_FOUND',
                'api.ERROR.CALCULATOR.NOT_FOUND'
            );
        }

        return match ($tabs) {
            'materials' => $calculator->first()->materials()->paginate(10),
            'material_rates' => $calculator->first()->materialRates()->paginate(10),
            'others' => $calculator->first()->others()->paginate(10),
            default => $calculator->first()->materials()->paginate(10),
        };
    }

    public function storeCalculator($request): Calculator
    {
        return $this->repository->storeCalculator($request);
    }

    public function updateCalculator($calculator, $request): Calculator
    {
        return $this->repository->updateCalculator($calculator, $request);
    }

    public function destroyCalculator(array $ids, bool $force = false): Collection
    {
        $calculators = $this->repository->getCalculatorByIds($ids);
        foreach ($calculators as $lead) {
            $this->repository->destroyCalculator($lead, $force);
        }

        return $calculators;
    }
}
