<?php

namespace App\Http\Controllers\Dashboard;

use App\Helpers\ModuleLangHelper;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Resources\Dashboard\CalculatorResource;
use App\Models\Calculator;
use App\Services\Dashboard\CalculatorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CalculatorController extends Controller
{
    protected $service;
    protected string $moduleName = 'calculator';

    public function __construct(CalculatorService $calculatorService)
    {
        $this->service = $calculatorService;
    }

    public function listCalculators(Request $request): JsonResponse
    {
        $res = $this->service->listCalculators($request);

        return ResponseHelper::success(
            paginate_with_resource(CalculatorResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'list')
        );
    }

    public function showCalculator(Calculator $calculator_id): JsonResponse
    {
        $res = $this->service->showCalculator($calculator_id);
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'show'));
    }
}
