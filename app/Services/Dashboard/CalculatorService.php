<?php

namespace App\Services\Dashboard;

use App\Exceptions\TranslatableException;
use App\Models\Calculator;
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

    public function showCalculator($calculator): Collection
    {
        return $this->repository->getCalculatorByIds([$calculator->id]);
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
