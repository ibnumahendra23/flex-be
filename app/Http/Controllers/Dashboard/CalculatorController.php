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

    public function storeCalculator(StoreCalculatorRequest $request): JsonResponse
    {
        $res = $this->service->storeCalculator($request->all());
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'store'));
    }

    public function updateCalculator(Calculator $calculator_id, UpdateCalculatorRequest $request): JsonResponse
    {
        $res = $this->service->updateCalculator($calculator_id, $request->all());
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'update'));
    }
    public function destroyCalculator(DeleteMultipleRequest $request): JsonResponse
    {
        // $this->authorize('destroy', Agreement::class);

        $ids = $request->validated('ids');
        $force = filter_var($request->query('force', false), FILTER_VALIDATE_BOOLEAN);
        $res = $this->service->destroyCalculator($ids, $force);

        return ResponseHelper::success(
            CalculatorResource::collection($res),
            ModuleLangHelper::get($this->moduleName, 'destroy_multiple')
        );
    }

    // =================================== Material ===================================\\
    public function listMaterials(Calculator $calculator_id, Request $request): JsonResponse
    {
        $res = $this->service->listMaterials($calculator_id, $request);

        return ResponseHelper::success(
            paginate_with_resource(CalculatorMaterialResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'material.list')
        );
    }

    public function showMaterial(Calculator $calculator_id, CalculatorMaterial $material_id): JsonResponse
    {
        $res = $this->service->showMaterial($calculator_id, $material_id);
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'material.show'));
    }

    public function storeMaterial(Calculator $calculator_id, StoreCalculatorMaterialRequest $request): JsonResponse
    {
        $res = $this->service->storeMaterial($calculator_id, $request->all());
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'material.store'));
    }

    public function updateMaterial(Calculator $calculator_id, CalculatorMaterial $material_id, UpdateCalculatorMaterialRequest $request): JsonResponse
    {
        $res = $this->service->updateMaterial($calculator_id, $material_id, $request->all());
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'material.update'));
    }
    public function destroyMaterial(Calculator $calculator_id, DeleteMultipleRequest $request): JsonResponse
    {
        // $this->authorize('destroy', Agreement::class);

        $ids = $request->validated('ids');
        $force = filter_var($request->query('force', false), FILTER_VALIDATE_BOOLEAN);
        $res = $this->service->destroyMaterial($calculator_id, $ids, $force);

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'destroy_multiple')
        );
    }

    // =================================== Receipt ===================================\\
    public function listCalculatorReceipt(Calculator $calculator_id, Request $request): JsonResponse
    {
        $res = $this->service->listCalculatorReceipt($calculator_id, $request);

        return ResponseHelper::success(
            paginate_with_resource(CalculatorReceiptResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'receipt.list')
        );
    }
    public function updateCalculatorReceipt(Calculator $calculator_id, Request $request): JsonResponse
    {
        $request->validate([
            'company_product_id' => ['required', 'uuid', 'exists:company_products,id'],

            'sections' => ['required', 'array'],
            'sections.*.id' => ['nullable', 'uuid'],
            'sections.*.name' => ['required', 'string'],

            'sections.*.materials' => ['required', 'array'],
            'sections.*.materials.*.material_id' => ['required', 'uuid'],
            'sections.*.materials.*.quantity' => ['required', 'string'],
        ]);

        $res = $this->service->updateCalculatorReceipt($calculator_id, $request->all());
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'receipt.update'));
    }
}
