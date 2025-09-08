<?php

namespace App\Repositories\Dashboard\Calculator;

use App\Models\Calculator;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

interface CalculatorRepositoryInterface
{
    public function listCalculators(Request $request): LengthAwarePaginator;

    public function showCalculator(Calculator $calculator): Calculator;
    
}
