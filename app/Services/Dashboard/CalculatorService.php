<?php

namespace App\Services\Dashboard;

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

    public function listCalculators(Request $request): LengthAwarePaginator
    {
        return $this->repository->listCalculators($request);
    }

    public function showCalculator($calculator): Calculator
    {
        return $this->repository->showCalculator($calculator);
    }

}
