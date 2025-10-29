<?php

namespace App\Http\Controllers\Dashboard;

use App\Exceptions\TranslatableException;
use App\Helpers\ModuleLangHelper;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\Product\DestroyProductRequest;
use App\Http\Requests\Dashboard\Product\StoreCategoryProductRequest;
use App\Http\Requests\Dashboard\Product\StoreProductRequest;
use App\Http\Requests\DeleteMultipleRequest;
use App\Models\CompanyProduct;
use App\Models\CompanyProductCategory;
use App\Services\Dashboard\ProductService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{

    protected $service;
    protected string $moduleName = 'product';

    public function __construct(ProductService $service)
    {
        $this->service = $service;
    }
    /**
     * List product categories
     */
    public function listCategoryProduct(Request $request)
    {
        // $this->authorize('viewAny', CompanyProductCategory::class);
        $res = $this->service->listCategoryProduct($request);
        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'index')
        );
    }

    public function storeCategoryProduct(StoreCategoryProductRequest $request): JsonResponse
    {
        $res = $this->service->storeCategoryProduct($request->validated());
        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'store')
        );
    }

    public function updateCategoryProduct(StoreCategoryProductRequest $request, CompanyProductCategory $data): JsonResponse
    {
        $res = $this->service->updateCategoryProduct($data, $request->validated());
        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'update')
        );
    }

    public function destroyCategoryProduct(DeleteMultipleRequest $request): JsonResponse
    {
        $id = $request->validated('ids');
        $force = filter_var($request->query('force', false), FILTER_VALIDATE_BOOLEAN);
        $res = $this->service->destroyCategoryProduct($id, $force);

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'destroy')
        );
    }

    //----------------- Product Management -----------------//
    public function listProduct(Request $request)
    {
        $this->authorize('view', CompanyProduct::class);
        $res = $this->service->listProduct($request);
        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'index')
        );
    }
    public function storeProduct(StoreProductRequest $request): JsonResponse
    {
        $this->authorize('create', CompanyProduct::class);
        $res = $this->service->storeProduct($request->validated());
        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'store')
        );
    }

    public function updateProduct(StoreProductRequest $request, CompanyProduct $data): JsonResponse
    {
        $this->authorize('update', CompanyProduct::class);
        $res = $this->service->updateProduct($data, $request->validated());
        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'update')
        );
    }

    public function destroyProduct(DeleteMultipleRequest $request): JsonResponse
    {
        $this->authorize('delete', CompanyProduct::class);
        $id = $request->validated('ids');
        $force = filter_var($request->query('force', false), FILTER_VALIDATE_BOOLEAN);
        $res = $this->service->destroyProduct($id, $force);

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'destroy')
        );
    }

    public function showProduct(CompanyProduct $data): JsonResponse
    {
        $this->authorize('view', CompanyProduct::class);
        $res = $this->service->showProduct($data);
        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'show')
        );
    }
}
