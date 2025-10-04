<?php

namespace App\Http\Controllers\Dashboard;

use App\Helpers\ModuleLangHelper;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\Calculator\StoreCalculatorMaterialRequest;
use App\Http\Requests\Dashboard\Calculator\StoreCalculatorRequest;
use App\Http\Requests\Dashboard\Calculator\UpdateCalculatorMaterialRequest;
use App\Http\Requests\Dashboard\Calculator\UpdateCalculatorRequest;
use App\Http\Requests\DeleteMultipleRequest;
use App\Http\Resources\Dashboard\CalculatorMaterialResource;
use App\Http\Resources\Dashboard\CalculatorMaterialsRatesResource;
use App\Http\Resources\Dashboard\CalculatorMaterialsResource;
use App\Http\Resources\Dashboard\CalculatorOtherResource;
use App\Http\Resources\Dashboard\CalculatorReceiptResource;
use App\Http\Resources\Dashboard\CalculatorResource;
use App\Models\Calculator;
use App\Models\CalculatorMaterial;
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

    // =================================== Calculator ===================================\\
    public function listCalculators(Request $request): JsonResponse
    {
        $this->authorize('view', Calculator::class);
        $res = $this->service->listCalculators($request);

        return ResponseHelper::success(
            paginate_with_resource(CalculatorResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'list')
        );
    }
    public function tabsCalculator(Calculator $calculator_id, Request $request): JsonResponse
    {
        $tabs = $request->query('tab', 'materials');
        $res = $this->service->tabsCalculator($calculator_id, $request);

        return match ($tabs) {
            'materials' => ResponseHelper::success(paginate_with_resource(CalculatorMaterialsResource::class, $res), ModuleLangHelper::get($this->moduleName, 'tabs')),
            'material_rates' => ResponseHelper::success(paginate_with_resource(CalculatorMaterialsRatesResource::class, $res), ModuleLangHelper::get($this->moduleName, 'tabs')),
            'others' => ResponseHelper::success(paginate_with_resource(CalculatorOtherResource::class, $res), ModuleLangHelper::get($this->moduleName, 'tabs')),
            default => ResponseHelper::success(paginate_with_resource(CalculatorMaterialsResource::class, $res), ModuleLangHelper::get($this->moduleName, 'tabs')),
        };
    }

    public function showCalculator(Calculator $calculator_id): JsonResponse
    {
        $this->authorize('view', Calculator::class);
        $res = $this->service->showCalculator($calculator_id);
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'show'));
    }

    public function storeCalculator(StoreCalculatorRequest $request): JsonResponse
    {
        $this->authorize('create', Calculator::class);
        $res = $this->service->storeCalculator($request);
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'store'));
    }

    public function updateCalculator(Calculator $calculator_id, UpdateCalculatorRequest $request): JsonResponse
    {
        $this->authorize('update', Calculator::class);
        $res = $this->service->updateCalculator($calculator_id, $request);
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'update'));
    }
    public function destroyCalculator(DeleteMultipleRequest $request): JsonResponse
    {
        $this->authorize('delete', Calculator::class);

        $ids = $request->validated('ids');
        $force = filter_var($request->query('force', false), FILTER_VALIDATE_BOOLEAN);
        $res = $this->service->destroyCalculator($ids, $force);

        return ResponseHelper::success(
            CalculatorResource::collection($res),
            ModuleLangHelper::get($this->moduleName, 'destroy_multiple')
        );
    }
}
