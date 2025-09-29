<?php

namespace App\Repositories\Dashboard\Calculator;

use App\Models\Calculator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

interface CalculatorRepositoryInterface
{
    public function listCalculators(Request $request): LengthAwarePaginator;

    public function getCalculatorByIds(array $ids): Collection;

    public function showCalculator(Calculator $calculator): Calculator;

    public function storeCalculator($request): Calculator;

    public function destroyCalculator(Calculator $calculator, bool $force = false): Calculator;

    public function updateCalculator($calculator, $request): Calculator;
}
