<?php

namespace App\Repositories\Dashboard\Calculator;

use App\Models\Calculator;
use App\Models\CalculatorMaterial;
use App\Models\CalculatorReceipt;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

interface CalculatorRepositoryInterface
{
    public function listCalculators(Request $request): LengthAwarePaginator;
    public function getCalculatorByIds(array $ids): Collection;
    public function storeCalculator($request): Calculator;
    public function destroyCalculator(Calculator $calculator, bool $force = false): Calculator;
    public function updateCalculator($calculator, $request): Calculator;

    public function listMaterials(Calculator $calculator_id, Request $request): LengthAwarePaginator;
    public function storeMaterial($calculator, $request): CalculatorMaterial;
    public function updateMaterial($material, $request): CalculatorMaterial;
    public function getCalculatorMaterialByIds(array $ids): Collection;
    public function destroyMaterial($material, bool $force = false): CalculatorMaterial;

    public function listCalculatorReceipt(Calculator $calculator_id, Request $request): LengthAwarePaginator;
    public function updateCalculatorReceipt($calculator, $request): CalculatorReceipt;
}
